<?php

namespace App\Services;

use Config\Database;

/**
 * CommissionTaxService
 * -----------------------------------------------------------------------------
 * Single source of truth for the tax breakdown of a broker COMMISSION payout.
 * Pure calculation — reads the admin-managed settings, resolves the broker's
 * tax profile, and returns the GST + TDS split. No DB writes.
 *
 * Rates come from the EXISTING Tax settings menu (not hardcoded):
 *   GST rate            = settings.gst_deductable   (e.g. 18)
 *   commission TDS rate = settings.tds_payable      (TDS deducted on payouts)
 *   no-PAN TDS rate     = settings.tds_no_pan_rate  (default 20)
 *   TDS section label   = settings.tds_commission_section (e.g. '194H')
 *   GST mode            = settings.commission_gst_mode    ('inclusive')
 *
 * GST-INCLUSIVE model (COMPANY_BROKER_DESIGN.md): when the broker is
 * GST-registered the drawn commission already INCLUDES GST, so GST is
 * back-calculated (×100/(100+rate)) and shown separately (for the company's
 * ITC). TDS is computed on the PRE-GST taxable value (CBDT Circular 23/2017).
 * The net paid to the broker is (gross − TDS); the GST stays with the broker to
 * remit. Individuals / non-GST companies have no GST line — TDS only.
 *
 * Place of supply: CGST+SGST when the broker's state == GSIPL's state, else IGST.
 */
class CommissionTaxService
{
    protected $db;
    private array $cfg;

    public function __construct()
    {
        $this->db  = Database::connect();
        $this->cfg = $this->loadConfig();
    }

    private function setting(string $key, $default = null)
    {
        $r = $this->db->table('settings')->select('value')->where('key', $key)->get()->getRowArray();
        return ($r && $r['value'] !== null && $r['value'] !== '') ? $r['value'] : $default;
    }

    private function loadConfig(): array
    {
        // GSIPL home state: explicit company_settings.state_code, else derive
        // from the platform's own GSTIN (first two digits).
        $cs = $this->db->table('company_settings')->select('state_code, gst_no')->limit(1)->get()->getRowArray() ?: [];
        $homeState = trim((string) ($cs['state_code'] ?? ''));
        if ($homeState === '' && !empty($cs['gst_no'])) {
            $homeState = substr(preg_replace('/\s+/', '', (string) $cs['gst_no']), 0, 2);
        }

        return [
            'gst_rate'    => (float)  $this->setting('gst_deductable', 0),
            // 194H commission rate: dedicated setting, else the general payout rate
            // when it is positive, else the statutory 2% (a stored 0 used to switch
            // TDS off for every payout, including those above the threshold).
            'tds_rate'    => (float)  ($this->setting('tds_commission_rate') ?? ((float) $this->setting('tds_payable', 0) > 0 ? $this->setting('tds_payable') : 2)),
            // Sec 194H: no TDS unless the commission paid exceeds this amount.
            'tds_threshold' => (float) $this->setting('tds_commission_threshold', 20000),
            'tds_no_pan'  => (float)  $this->setting('tds_no_pan_rate', 20),
            'tds_section' => (string) $this->setting('tds_commission_section', '194H'),
            'gst_mode'    => (string) $this->setting('commission_gst_mode', 'inclusive'),
            'home_state'  => $homeState,
        ];
    }

    /**
     * Resolve a user's tax profile and compute the breakdown for a payout.
     *
     * @param float $amount Gross commission drawn (GST-inclusive for GST brokers)
     */
    public function computeForUser(float $amount, int $userId, ?float $thresholdBase = null): array
    {
        $user = $this->db->table('users')->select('entity_type, is_gst_registered, pancard, first_name, last_name')
            ->where('id', $userId)->get()->getRowArray() ?: [];
        $gst = $this->db->table('user_gst')->where('user_id', $userId)->get()->getRowArray();

        $companyType     = (string) ($gst['company_type'] ?? '');
        $needsCompanyPan = in_array($companyType, ['LLC', 'Private Limited', 'Public Limited'], true);
        // Proprietorship / individual use the personal PAN; other entities the company PAN.
        $hasPan = $needsCompanyPan ? !empty($gst['company_pan']) : !empty($user['pancard']);

        return $this->compute($amount, [
            'is_company'   => (($user['entity_type'] ?? 'Individual') === 'Company'),
            'has_gst'      => !empty($gst['gst_number']),
            'broker_state' => trim((string) ($gst['state_code'] ?? '')),
            'has_pan'      => $hasPan,
            'legal_name'   => $gst['legal_name'] ?? trim(((string) ($user['first_name'] ?? '')) . ' ' . ((string) ($user['last_name'] ?? ''))),
            'gstin'        => $gst['gst_number'] ?? null,
            'company_type' => $companyType ?: null,
        ], $thresholdBase);
    }

    /**
     * Pure computation from a resolved tax profile.
     *
     * @param array $p keys: is_company, has_gst, broker_state, has_pan, legal_name, gstin, company_type
     * @return array full breakdown (see the return literal)
     */
    public function compute(float $amount, array $p, ?float $thresholdBase = null): array
    {
        $amount  = round(max(0.0, $amount), 2);
        $hasGst  = !empty($p['has_gst']);
        $gstRate = $hasGst ? $this->cfg['gst_rate'] : 0.0;

        // GST-inclusive back-calc (only when GST applies and the rate is > 0).
        if ($hasGst && $gstRate > 0) {
            $taxable = round($amount * 100 / (100 + $gstRate), 2);
        } else {
            $taxable = $amount;
        }
        $gstTotal = round($amount - $taxable, 2);

        // Place of supply: intra-state (CGST+SGST) if broker state == GSIPL state,
        // else inter-state (IGST). If either state is unknown, default to intra
        // (the common case) so a number is always produced; the invoice can flag it.
        $home  = $this->cfg['home_state'];
        $bs    = (string) ($p['broker_state'] ?? '');
        $intra = ($home === '' || $bs === '') ? true : ($home === $bs);

        $cgst = $sgst = $igst = 0.0;
        if ($hasGst && $gstTotal > 0) {
            if ($intra) {
                $cgst = round($gstTotal / 2, 2);
                $sgst = round($gstTotal - $cgst, 2); // absorb rounding remainder into SGST
            } else {
                $igst = $gstTotal;
            }
        }

        // TDS on the PRE-GST taxable value; a payee without PAN attracts the
        // higher statutory rate.
        // Sec 194H applies only when the commission exceeds the threshold. The
        // test uses the gross commission ($thresholdBase) so a credit-note
        // adjustment cannot push a large payout under the limit.
        $tdsRate  = !empty($p['has_pan']) ? $this->cfg['tds_rate'] : $this->cfg['tds_no_pan'];
        $testBase = $thresholdBase ?? $amount;
        $tdsApplies = $testBase > $this->cfg['tds_threshold'];
        if (!$tdsApplies) {
            $tdsRate = 0.0;
        }
        $tds     = round($taxable * $tdsRate / 100, 2);
        $net     = round($amount - $tds, 2);

        return [
            'gross'           => $amount,
            'is_company_gst'  => $hasGst,
            'taxable'         => $taxable,
            'gst_rate'        => $gstRate,
            'gst_total'       => $gstTotal,
            'cgst'            => $cgst,
            'sgst'            => $sgst,
            'igst'            => $igst,
            'place_of_supply' => $intra ? 'intra' : 'inter',
            'tds_section'     => $this->cfg['tds_section'],
            'tds_rate'        => $tdsRate,
            'tds_amount'      => $tds,
            'tds_applicable'  => $tdsApplies,
            'tds_threshold'   => $this->cfg['tds_threshold'],
            'net_payable'     => $net,
            'has_pan'         => !empty($p['has_pan']),
            'legal_name'      => $p['legal_name'] ?? null,
            'gstin'           => $p['gstin'] ?? null,
            'company_type'    => $p['company_type'] ?? null,
        ];
    }
}
