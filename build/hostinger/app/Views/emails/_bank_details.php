<?php
/**
 * Bank-details partial for payment-acknowledgement email.
 *
 * Renders the company's currently-active bank account so the customer
 * can save it in their banking app for direct-transfer top-ups.
 * Bank transfers don't attract gateway fees, so this is a value-add
 * for the user with no downside.
 *
 * Expected view variables (provided by EmailService::sendPaymentAckEmail):
 *   $bank    — array|null  Active row from company_bank_accounts (or null)
 *   $company — array|null  Row 1 from company_settings (or null)
 *
 * Renders NOTHING when $bank is empty — silent skip is preferable to
 * showing "Bank details not available" since the email already covered
 * the payment that was just made.
 */
?>
<?php if (!empty($bank)): ?>
<!-- ============================================================== -->
<!-- Save for future direct payments (no gateway fees)              -->
<!-- ============================================================== -->
<table cellpadding="0" cellspacing="0" border="0" width="100%"
       style="margin: 24px 0; border-collapse: collapse; font-family: 'Segoe UI', Arial, Helvetica, sans-serif;">
    <tr>
        <td style="background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; padding: 20px;">

            <!-- Heading -->
            <p style="margin: 0 0 6px; font-size: 14px; font-weight: 700; color: #1e3a8a;">
                💳 Save these bank details for future payments
            </p>
            <p style="margin: 0 0 16px; font-size: 12px; color: #475569; line-height: 1.5;">
                You can pay your next instalment / top-up directly to our company bank account.
                <strong>Bank transfers don't attract any payment-gateway charges</strong> &mdash; the entire
                amount you send reaches us, with no deductions on your side.
                Save these details in your banking app for one-tap transfers next time.
            </p>

            <!-- Bank details table -->
            <table cellpadding="0" cellspacing="0" border="0" width="100%"
                   style="border-collapse: collapse; background: #ffffff; border-radius: 6px; overflow: hidden; border: 1px solid #e2e8f0;">
                <?php if (!empty($company['company_name'])): ?>
                <tr>
                    <td style="padding: 10px 14px; font-size: 12px; color: #64748b; width: 40%; border-bottom: 1px solid #f1f5f9;">
                        Account Holder
                    </td>
                    <td style="padding: 10px 14px; font-size: 13px; color: #0f172a; font-weight: 600; border-bottom: 1px solid #f1f5f9;">
                        <?= esc($company['company_name']) ?>
                    </td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td style="padding: 10px 14px; font-size: 12px; color: #64748b; width: 40%; border-bottom: 1px solid #f1f5f9;">
                        Bank Name
                    </td>
                    <td style="padding: 10px 14px; font-size: 13px; color: #0f172a; font-weight: 600; border-bottom: 1px solid #f1f5f9;">
                        <?= esc($bank['bank_name'] ?? '') ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 14px; font-size: 12px; color: #64748b; border-bottom: 1px solid #f1f5f9;">
                        Account Number
                    </td>
                    <td style="padding: 10px 14px; font-size: 13px; color: #0f172a; font-family: 'Courier New', monospace; font-weight: 700; letter-spacing: 0.5px; border-bottom: 1px solid #f1f5f9;">
                        <?= esc($bank['account_no'] ?? '') ?>
                    </td>
                </tr>
                <tr>
                    <td style="padding: 10px 14px; font-size: 12px; color: #64748b; border-bottom: 1px solid #f1f5f9;">
                        IFSC Code
                    </td>
                    <td style="padding: 10px 14px; font-size: 13px; color: #0f172a; font-family: 'Courier New', monospace; font-weight: 700; letter-spacing: 0.5px; border-bottom: 1px solid #f1f5f9;">
                        <?= esc($bank['ifsc_code'] ?? '') ?>
                    </td>
                </tr>
                <?php if (!empty($bank['branch_address'])): ?>
                <tr>
                    <td style="padding: 10px 14px; font-size: 12px; color: #64748b;">
                        Branch
                    </td>
                    <td style="padding: 10px 14px; font-size: 13px; color: #0f172a;">
                        <?= esc($bank['branch_address']) ?>
                    </td>
                </tr>
                <?php endif; ?>
            </table>

            <!-- Reference-note nudge -->
            <p style="margin: 14px 0 0; font-size: 11px; color: #64748b; line-height: 1.5;">
                <strong style="color: #1e3a8a;">Tip:</strong>
                When making a transfer, include your registered email or phone number in the
                payment reference. This helps our team reconcile your payment to your account quickly.
            </p>

        </td>
    </tr>
</table>
<?php endif; ?>