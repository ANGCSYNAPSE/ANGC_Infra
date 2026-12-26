<?php
/**
 * Reusable KYC panel. Include with:
 *   echo view('kyc/_panel', [
 *     'kycMode'      => 'self' | 'admin' | 'addon',
 *     'kycId'        => id,               // user id (self/admin) or addon id (addon)
 *     'kycEntity'    => $row,             // has kyc_status, *_verified, aadhar, pancard
 *     'kycIsCompany' => bool,             // show GST row + relabel PAN/Aadhaar (users only)
 *     'kycGstin'     => 'xx…',            // prefill GSTIN (company)
 *     'kycShowBank'  => true,             // false for add-on users (no own bank)
 *     'kycBankAccounts' => [],             // accounts shown only to an admin reviewer
 *     'kycBankDriver' => 'mock' | name,    // verification source disclosure
 *   ]);
 *
 * self  → kyc/*          admin → kyc/admin/* (posts user_id)   addon → kyc/addon/* (posts addon_id)
 */
$mode      = in_array(($kycMode ?? 'self'), ['self','admin','addon'], true) ? $kycMode : 'self';
$id        = (int) ($kycId ?? 0);
$e         = $kycEntity ?? [];
$isCompany = !empty($kycIsCompany);
$showBank  = $kycShowBank ?? ($mode !== 'addon');
$st        = $e['kyc_status'] ?? 'not_started';
$aOk       = (int) ($e['aadhaar_verified'] ?? 0) === 1;
$pOk       = (int) ($e['pan_verified'] ?? 0) === 1;
$bOk       = (int) ($e['bank_verified'] ?? 0) === 1;
$gOk       = (int) ($e['gst_verified'] ?? 0) === 1;
$bankAccounts = is_array($kycBankAccounts ?? null) ? $kycBankAccounts : [];
$bankDriver   = strtolower(trim((string) ($kycBankDriver ?? '')));
$isTestBankVerification = $bankDriver === 'mock';
$adminCanEnableBank = $mode === 'admin' && (string) session()->get('role_name') === 'Admin';

$config  = [
    'self'  => ['kyc/',       ''],
    'admin' => ['kyc/admin/', 'user_id'],
    'addon' => ['kyc/addon/', 'addon_id'],
][$mode];
$base    = $config[0];
$idParam = $config[1];

$panLabel  = $isCompany ? 'Company PAN' : 'PAN Card';
$aadhLabel = $isCompany ? 'Authorized Signatory Aadhaar' : 'Aadhaar Number';
$badge = [
    'verified' => ['Verified', '#1f7a64', '#e7f6f1'],
    'pending'  => ['In Progress', '#8a6414', '#fbf3dd'],
    'failed'   => ['Failed', '#b23a57', '#fdecf0'],
][$st] ?? ['Not Started', '#334155', '#e2e8f0'];
if ($isTestBankVerification) {
    // The mock driver is useful for staging, but must never look like a
    // production KYC result to an administrator.
    $badge = ['Test Mode', '#8a6414', '#fbf3dd'];
}
?>
<div class="kyc-panel" data-base="<?= esc(site_url($base), 'attr') ?>" data-idparam="<?= esc($idParam, 'attr') ?>" data-id="<?= $id ?>"
     style="border:1px solid #e2e8f0;border-radius:12px;padding:16px 18px;background:#fff;">
    <?= csrf_field() ?>
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:12px;">
        <div style="font-weight:800;font-size:.95rem;color:#0f172a;"><i class="uil uil-shield-check"></i> Online KYC Verification<?= $isCompany ? ' (Company)' : '' ?></div>
        <span class="kyc-status-badge" style="font-size:.7rem;font-weight:700;padding:3px 10px;border-radius:20px;color:<?= $badge[1] ?>;background:<?= $badge[2] ?>;"><?= $badge[0] ?></span>
    </div>
    <div class="kyc-row-msg" style="display:none;font-size:.78rem;padding:8px 10px;border-radius:8px;margin-bottom:10px;"></div>

    <!-- PAN -->
    <div class="kyc-row" data-check="pan" style="display:flex;gap:8px;align-items:flex-end;flex-wrap:wrap;padding:10px 0;border-top:1px solid #f1f5f9;">
        <div style="flex:1;min-width:180px;">
            <label style="font-size:.68rem;text-transform:uppercase;letter-spacing:.4px;color:#64748b;"><?= esc($panLabel) ?></label>
            <input type="text" class="form-control kyc-pan" maxlength="10" placeholder="ABCDE1234F"
                   value="<?= esc($e['pancard'] ?? '') ?>" style="text-transform:uppercase;" <?= $pOk ? 'readonly' : '' ?>>
        </div>
        <div class="kyc-check-state">
            <?php if ($pOk): ?><span style="color:#43a88f;font-weight:700;font-size:.8rem;"><i class="uil uil-check-circle"></i> Verified</span>
            <?php else: ?><button type="button" class="btn btn-sm btn-primary kyc-verify-pan">Verify</button><?php endif; ?>
        </div>
    </div>

    <?php if ($isCompany): ?>
    <!-- GST (company only) -->
    <div class="kyc-row" data-check="gst" style="display:flex;gap:8px;align-items:flex-end;flex-wrap:wrap;padding:10px 0;border-top:1px solid #f1f5f9;">
        <div style="flex:1;min-width:180px;">
            <label style="font-size:.68rem;text-transform:uppercase;letter-spacing:.4px;color:#64748b;">GSTIN</label>
            <input type="text" class="form-control kyc-gstin" maxlength="15" placeholder="15-character GSTIN"
                   value="<?= esc($kycGstin ?? '') ?>" style="text-transform:uppercase;" <?= $gOk ? 'readonly' : '' ?>>
        </div>
        <div class="kyc-check-state">
            <?php if ($gOk): ?><span style="color:#43a88f;font-weight:700;font-size:.8rem;"><i class="uil uil-check-circle"></i> Verified</span>
            <?php else: ?><button type="button" class="btn btn-sm btn-primary kyc-verify-gst">Verify</button><?php endif; ?>
        </div>
    </div>
    <?php endif; ?>

    <!-- Aadhaar (OTP) -->
    <div class="kyc-row" data-check="aadhaar" style="padding:10px 0;border-top:1px solid #f1f5f9;">
        <div style="display:flex;gap:8px;align-items:flex-end;flex-wrap:wrap;">
            <div style="flex:1;min-width:180px;">
                <label style="font-size:.68rem;text-transform:uppercase;letter-spacing:.4px;color:#64748b;"><?= esc($aadhLabel) ?></label>
                <input type="text" class="form-control kyc-aadhaar" maxlength="12" inputmode="numeric" placeholder="12-digit Aadhaar"
                       value="<?= esc($e['aadhar'] ?? '') ?>" <?= $aOk ? 'readonly' : '' ?>>
            </div>
            <div class="kyc-check-state">
                <?php if ($aOk): ?><span style="color:#43a88f;font-weight:700;font-size:.8rem;"><i class="uil uil-check-circle"></i> Verified</span>
                <?php else: ?><button type="button" class="btn btn-sm btn-outline-primary kyc-send-otp">Send OTP</button><?php endif; ?>
            </div>
        </div>
        <?php if (!$aOk): ?>
        <div class="kyc-otp-box" style="display:none;gap:8px;align-items:flex-end;flex-wrap:wrap;margin-top:8px;">
            <div style="min-width:140px;">
                <label style="font-size:.68rem;text-transform:uppercase;letter-spacing:.4px;color:#64748b;">Enter OTP<?= $mode !== 'self' ? ' (from the person)' : '' ?></label>
                <input type="text" class="form-control kyc-otp" maxlength="6" inputmode="numeric" placeholder="6-digit OTP">
            </div>
            <button type="button" class="btn btn-sm btn-primary kyc-verify-otp">Verify OTP</button>
        </div>
        <?php endif; ?>
    </div>

    <?php if ($showBank): ?>
    <!-- Bank -->
    <div class="kyc-row" data-check="bank" style="padding:10px 0;border-top:1px solid #f1f5f9;">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
            <div>
                <div style="font-size:.8rem;font-weight:700;color:#0f172a;"><?= $isCompany ? 'Company Bank Account' : 'Bank Account' ?></div>
                <div style="font-size:.72rem;color:#64748b;">
                    <?php if ($isTestBankVerification): ?>Test mode is enabled — this is not a live bank confirmation.
                    <?php elseif ($bOk): ?>A bank account has passed the live verification check.
                    <?php else: ?>No account has passed live verification yet.<?php endif; ?>
                </div>
            </div>
            <?php if ($isTestBankVerification): ?><span style="color:#8a6414;background:#fbf3dd;font-weight:700;font-size:.75rem;padding:3px 9px;border-radius:20px;"><i class="uil uil-flask"></i> Test mode</span>
            <?php elseif ($bOk): ?><span style="color:#43a88f;font-weight:700;font-size:.8rem;"><i class="uil uil-check-circle"></i> Verified</span>
            <?php else: ?><span style="color:#94a3b8;font-weight:600;font-size:.78rem;">Not verified</span><?php endif; ?>
        </div>

        <?php if ($mode === 'admin'): ?>
            <div style="margin-top:12px;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;background:#f8fafc;">
                <div style="padding:9px 12px;background:#fff;border-bottom:1px solid #e2e8f0;font-size:.75rem;font-weight:800;color:#334155;letter-spacing:.03em;text-transform:uppercase;">
                    User bank account details
                </div>
                <?php if ($bankAccounts === []): ?>
                    <div style="padding:13px;color:#64748b;font-size:.8rem;">This user has not added a bank account.</div>
                <?php else: ?>
                    <?php foreach ($bankAccounts as $bank): ?>
                        <?php
                            $bankVerified = (int) ($bank['is_verified'] ?? 0) === 1;
                            $bankDisabled = (int) ($bank['is_disabled'] ?? 0) === 1;
                            $isDefaultBank = (int) ($bank['default'] ?? 1) === 0;
                            $verifiedAt = trim((string) ($bank['verified_at'] ?? ''));
                        ?>
                        <div style="padding:12px;border-bottom:1px solid #e2e8f0;background:#fff;">
                            <div style="display:flex;justify-content:space-between;align-items:flex-start;gap:10px;flex-wrap:wrap;margin-bottom:9px;">
                                <div style="font-size:.84rem;font-weight:800;color:#0f172a;"><?= esc($bank['bankname'] ?? 'Bank account') ?></div>
                                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                                    <?php if ($isDefaultBank): ?><span style="font-size:.68rem;font-weight:700;padding:2px 7px;border-radius:12px;background:#fbd5cb;color:#d94a2b;">Default</span><?php endif; ?>
                                    <?php if ($bankDisabled): ?><span style="font-size:.68rem;font-weight:700;padding:2px 7px;border-radius:12px;background:#fdecf0;color:#b23a57;">Disabled</span>
                                    <?php elseif ($isTestBankVerification && $bankVerified): ?><span style="font-size:.68rem;font-weight:700;padding:2px 7px;border-radius:12px;background:#fbf3dd;color:#8a6414;">Test result only</span>
                                    <?php elseif ($bankVerified): ?><span style="font-size:.68rem;font-weight:700;padding:2px 7px;border-radius:12px;background:#e7f6f1;color:#1f7a64;">Live verified</span>
                                    <?php else: ?><span style="font-size:.68rem;font-weight:700;padding:2px 7px;border-radius:12px;background:#fbf3dd;color:#8a6414;">Under verification</span><?php endif; ?>
                                    <?php if ($bankDisabled && $adminCanEnableBank): ?>
                                        <form action="<?= esc(site_url('userbank/enable/' . (int) $bank['id_bank']), 'attr') ?>" method="post" style="display:inline;"
                                              data-confirm="Enable this bank account for the user?" data-confirm-title="Enable bank account" data-confirm-tone="warning" data-confirm-ok="Enable">
                                            <?= csrf_field() ?>
                                            <input type="hidden" name="_method" value="PUT">
                                            <input type="hidden" name="return_to" value="profile/viewuser/<?= (int) $id ?>">
                                            <button type="submit" class="btn btn-sm btn-success" style="font-size:.7rem;padding:2px 8px;line-height:1.4;">Enable account</button>
                                        </form>
                                    <?php endif; ?>
                                    <?php if (!$bankDisabled && !$bankVerified): ?>
                                        <button type="button" class="btn btn-sm btn-primary kyc-verify-bank" data-bank-id="<?= (int) $bank['id_bank'] ?>" style="font-size:.7rem;padding:2px 8px;line-height:1.4;">
                                            <?= $isTestBankVerification ? 'Run test check' : 'Verify account' ?>
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(155px,1fr));gap:10px 16px;font-size:.75rem;">
                                <div><div style="color:#64748b;text-transform:uppercase;font-size:.64rem;font-weight:700;letter-spacing:.04em;">Account holder</div><div style="color:#0f172a;font-weight:600;margin-top:2px;"><?= esc($bank['accountname'] ?? '—') ?></div></div>
                                <div><div style="color:#64748b;text-transform:uppercase;font-size:.64rem;font-weight:700;letter-spacing:.04em;">Account number</div><div style="color:#0f172a;font-weight:600;margin-top:2px;letter-spacing:.02em;"><?= esc($bank['accountnumber'] ?? '—') ?></div></div>
                                <div><div style="color:#64748b;text-transform:uppercase;font-size:.64rem;font-weight:700;letter-spacing:.04em;">IFSC</div><div style="color:#0f172a;font-weight:600;margin-top:2px;"><?= esc($bank['bankifsc'] ?? '—') ?></div></div>
                                <div><div style="color:#64748b;text-transform:uppercase;font-size:.64rem;font-weight:700;letter-spacing:.04em;">Branch</div><div style="color:#0f172a;font-weight:600;margin-top:2px;"><?= esc($bank['bankbranch'] ?? '—') ?></div></div>
                                <?php if ($bankVerified): ?>
                                    <div><div style="color:#64748b;text-transform:uppercase;font-size:.64rem;font-weight:700;letter-spacing:.04em;">Verified holder</div><div style="color:#0f172a;font-weight:600;margin-top:2px;"><?= esc($bank['verified_holder_name'] ?? '—') ?></div></div>
                                    <div><div style="color:#64748b;text-transform:uppercase;font-size:.64rem;font-weight:700;letter-spacing:.04em;">Verification time</div><div style="color:#0f172a;font-weight:600;margin-top:2px;"><?= esc($verifiedAt !== '' ? date('d M Y, h:i A', strtotime($verifiedAt)) : '—') ?></div></div>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<?php if (!isset($GLOBALS['_kyc_panel_js'])): $GLOBALS['_kyc_panel_js'] = true; ?>
<script>
(function(){
    if (window.__kycPanelInit) return; window.__kycPanelInit = true;
    function csrf(panel){ var i = panel.querySelector('input[name^="csrf_"]'); return i ? {name:i.name, val:i.value, el:i} : null; }
    function post(panel, url, data){
        var c = csrf(panel); var fd = new FormData();
        Object.keys(data).forEach(function(k){ fd.append(k, data[k]); });
        if (c) fd.append(c.name, c.val);
        return fetch(url, {method:'POST', headers:{'X-Requested-With':'XMLHttpRequest'}, body:fd, credentials:'same-origin'})
            .then(function(r){ return r.json(); })
            .then(function(j){ if (j && j.csrf_hash && c){ c.el.value = j.csrf_hash; if (j.csrf_name) c.el.name = j.csrf_name; } return j; });
    }
    function msg(panel, ok, text){
        var m = panel.querySelector('.kyc-row-msg');
        m.style.display='block'; m.textContent=text;
        m.style.background = ok ? '#e7f6f1' : '#fdecf0'; m.style.color = ok ? '#1f7a64' : '#b23a57';
    }
    function setBadge(panel, status){
        var b = panel.querySelector('.kyc-status-badge');
        var map = {verified:['Verified','#1f7a64','#e7f6f1'], pending:['In Progress','#8a6414','#fbf3dd'], failed:['Failed','#b23a57','#fdecf0']};
        var s = map[status] || ['Not Started','#334155','#e2e8f0'];
        b.textContent = s[0]; b.style.color = s[1]; b.style.background = s[2];
    }
    // A number that just passed Online KYC is also filled into the profile form's
    // required Aadhaar / PAN fields (same ids as on the Profile page) and locked.
    function applyFill(fill){
        if (!fill) return;
        [['pancard','pancard'],['aadhar','aadhar']].forEach(function(p){
            if (!fill[p[0]]) return;
            var el = document.getElementById(p[1]);
            if (el && !el.disabled) { el.value = fill[p[0]]; el.readOnly = true; el.dispatchEvent(new Event('input', {bubbles:true})); }
        });
    }
    function markVerified(row){
        var st = row.querySelector('.kyc-check-state');
        if (st) st.innerHTML = '<span style="color:#43a88f;font-weight:700;font-size:.8rem;"><i class="uil uil-check-circle"></i> Verified</span>';
        var inp = row.querySelector('input'); if (inp) inp.readOnly = true;
    }
    document.querySelectorAll('.kyc-panel').forEach(function(panel){
        var base = panel.getAttribute('data-base');
        var idParam = panel.getAttribute('data-idparam');
        var idVal = panel.getAttribute('data-id');
        var extra = {}; if (idParam) extra[idParam] = idVal;
        function run(btn, url, payload, rowSel){
            btn.disabled=true; var t=btn.textContent; btn.textContent='…';
            post(panel, base+url, Object.assign({}, payload, extra)).then(function(j){
                btn.disabled=false; btn.textContent=t; msg(panel, j.ok, j.message||'');
                if (j.ok){ if (rowSel){ markVerified(panel.querySelector(rowSel)); } if (j.kyc_status) setBadge(panel, j.kyc_status); applyFill(j.fill); }
                return j;
            }).catch(function(){ btn.disabled=false; btn.textContent=t; msg(panel,false,'Network error.'); });
        }
        var panBtn = panel.querySelector('.kyc-verify-pan');
        if (panBtn) panBtn.addEventListener('click', function(){ run(panBtn,'pan',{pancard:(panel.querySelector('.kyc-pan').value||'').toUpperCase().trim()},'[data-check="pan"]'); });

        var gstBtn = panel.querySelector('.kyc-verify-gst');
        if (gstBtn) gstBtn.addEventListener('click', function(){ run(gstBtn,'gst',{gstin:(panel.querySelector('.kyc-gstin').value||'').toUpperCase().trim()},'[data-check="gst"]'); });

        var otpBtn = panel.querySelector('.kyc-send-otp');
        if (otpBtn) otpBtn.addEventListener('click', function(){
            otpBtn.disabled=true; otpBtn.textContent='Sending…';
            post(panel, base+'aadhaar/init', Object.assign({aadhaar:(panel.querySelector('.kyc-aadhaar').value||'').replace(/\D/g,'')}, extra)).then(function(j){
                otpBtn.disabled=false; otpBtn.textContent='Send OTP'; msg(panel, j.ok, j.message||'');
                if (j.ok){ var box=panel.querySelector('.kyc-otp-box'); if(box) box.style.display='flex'; }
            }).catch(function(){ otpBtn.disabled=false; otpBtn.textContent='Send OTP'; msg(panel,false,'Network error.'); });
        });

        var verBtn = panel.querySelector('.kyc-verify-otp');
        if (verBtn) verBtn.addEventListener('click', function(){
            verBtn.disabled=true; verBtn.textContent='Verifying…';
            post(panel, base+'aadhaar/verify', Object.assign({otp:(panel.querySelector('.kyc-otp').value||'').trim()}, extra)).then(function(j){
                verBtn.disabled=false; verBtn.textContent='Verify OTP'; msg(panel, j.ok, j.message||'');
                if (j.ok){ markVerified(panel.querySelector('[data-check="aadhaar"]')); var box=panel.querySelector('.kyc-otp-box'); if(box) box.style.display='none'; if(j.kyc_status) setBadge(panel, j.kyc_status); applyFill(j.fill); }
            }).catch(function(){ verBtn.disabled=false; verBtn.textContent='Verify OTP'; msg(panel,false,'Network error.'); });
        });

        panel.querySelectorAll('.kyc-verify-bank').forEach(function(bankBtn){
            bankBtn.addEventListener('click', function(){
                var original = bankBtn.textContent;
                bankBtn.disabled = true;
                bankBtn.textContent = 'Verifying…';
                post(panel, base + 'bank', Object.assign({bank_id: bankBtn.getAttribute('data-bank-id')}, extra)).then(function(j){
                    msg(panel, j.ok, j.message || '');
                    if (j.ok) {
                        // Reload so the account badge, holder result and the
                        // withdrawal gate all reflect the saved result.
                        window.setTimeout(function(){ window.location.reload(); }, 450);
                        return;
                    }
                    bankBtn.disabled = false;
                    bankBtn.textContent = original;
                }).catch(function(){
                    bankBtn.disabled = false;
                    bankBtn.textContent = original;
                    msg(panel, false, 'Network error.');
                });
            });
        });
    });
})();
</script>
<?php endif; ?>
