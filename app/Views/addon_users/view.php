<?php // app/Views/addon_users/view.php
/**
 * Addon User Detail View — Admin
 * Variables: $addon (array with joined fields), $relations (array)
 */
$statusMap = [
    0 => ['label' => 'Pending Review', 'cls' => 'chip-pending',  'icon' => '⏳'],
    1 => ['label' => 'Approved',       'cls' => 'chip-verified', 'icon' => '✓'],
    5 => ['label' => 'Rejected',       'cls' => 'chip-rejected', 'icon' => '✗'],
];
$status = $statusMap[(int)$addon['verified']] ?? $statusMap[0];
?>
<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet"/>
<link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" id="app-default-stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@500;600&display=swap" rel="stylesheet"/>
<style>
/* ── Shared design tokens ── */
:root {
    --ink:#0f172a; --body:#334155; --muted:#64748b; --faint:#94a3b8;
    --border:#e2e8f0; --bg:#f1f5f9; --surface:#ffffff;
    --blue:#333333; --blue-lt:#fdeee9; --blue-dk:#d94a2b;
    --green:#43a88f; --green-lt:#e7f6f1;
    --amber:#e2b84d; --amber-lt:#fbf3dd;
    --red:#dd5c7a; --red-lt:#fdecf0;
    --r:12px; --r-sm:8px; --r-xs:6px;
    --shadow:0 1px 2px rgba(15,23,42,.05),0 4px 12px rgba(15,23,42,.06);
    --shadow-lg:0 10px 40px rgba(15,23,42,.14);
    --font:'Plus Jakarta Sans',sans-serif; --font-serif:'Lora',serif;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0;}
body{background:var(--bg)!important;font-family:var(--font)!important;color:var(--body);}
.pf-hero{background:linear-gradient(135deg,#1e1b4b 0%,#312e81 40%,#d94a2b 70%,#333333 100%);position:relative;overflow:hidden;padding:36px 32px 28px;}
.pf-hero::before{content:'';position:absolute;inset:0;pointer-events:none;background:radial-gradient(ellipse 55% 120% at 5% 60%,rgba(51,51,51,.30) 0%,transparent 65%),radial-gradient(ellipse 40% 70% at 90% 10%,rgba(165,180,252,.20) 0%,transparent 55%);}
.pf-hero-inner{position:relative;z-index:1;display:flex;align-items:center;gap:22px;flex-wrap:wrap;}
.pf-avatar{width:90px;height:90px;border-radius:50%;border:3px solid rgba(255,255,255,.85);object-fit:cover;display:block;background:rgba(255,255,255,.15);box-shadow:0 4px 20px rgba(0,0,0,.35);}
.pf-identity{flex:1;min-width:0;}
.pf-name{font-family:var(--font-serif);font-size:1.5rem;font-weight:600;color:#fff;line-height:1.2;margin:0 0 4px;}
.pf-sub{font-size:.82rem;color:rgba(255,255,255,.72);margin:0 0 10px;}
.pf-chip{font-size:.68rem;font-weight:700;letter-spacing:.3px;text-transform:uppercase;padding:4px 12px;border-radius:20px;display:inline-flex;align-items:center;gap:4px;backdrop-filter:blur(4px);}
.chip-verified{background:rgba(67,168,143,.25);color:#6ee7b7;border:1px solid rgba(110,231,183,.3);}
.chip-pending{background:rgba(226, 184, 77,.25);color:#f0dba3;border:1px solid rgba(252,211,77,.3);}
.chip-rejected{background:rgba(221,92,122,.25);color:#f6c3cf;border:1px solid rgba(252,165,165,.3);}
.chip-addon{background:rgba(56,189,248,.2);color:#7dd3fc;border:1px solid rgba(125,211,252,.3);}
.pf-header-actions{display:flex;align-items:center;gap:10px;flex-shrink:0;margin-left:auto;}
.pf-body{max-width:1200px;margin:0 auto;padding:28px 28px 80px;}
.pf-grid{display:grid;grid-template-columns:280px 1fr;gap:20px;}
@media(max-width:992px){.pf-grid{grid-template-columns:1fr;}}
.pf-card{background:var(--surface);border:1px solid var(--border);border-radius:var(--r);box-shadow:var(--shadow);margin-bottom:16px;overflow:hidden;}
.pf-card-head{padding:15px 18px 14px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between;}
.pf-card-title{font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.7px;color:var(--ink);margin:0;display:flex;align-items:center;gap:8px;}
.pf-card-title .ct-icon{width:24px;height:24px;background:var(--blue-lt);color:var(--blue);border-radius:var(--r-xs);display:flex;align-items:center;justify-content:center;font-size:.8rem;}
.pf-card-body{padding:18px;}
.info-row{display:flex;align-items:center;gap:11px;padding:9px 0;border-bottom:1px solid var(--border);}
.info-row:last-child{border-bottom:none;padding-bottom:0;}
.info-icon{width:30px;height:30px;border-radius:var(--r-xs);background:var(--blue-lt);color:var(--blue);display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0;}
.info-lbl{font-size:.65rem;text-transform:uppercase;letter-spacing:.4px;color:var(--faint);}
.info-val{font-size:.84rem;font-weight:600;color:var(--ink);word-break:break-all;}
.pf-alert{border-radius:var(--r-sm);padding:12px 16px;display:flex;gap:11px;align-items:flex-start;font-size:.82rem;margin-bottom:16px;line-height:1.5;}
.al-warn{background:var(--amber-lt);border:1px solid #f0dba3;color:#8a6414;}
.al-danger{background:var(--red-lt);border:1px solid #f6c3cf;color:#b23a57;}
.al-info{background:var(--green-lt);border:1px solid #6ee7b7;color:#064e3b;}
.al-neutral{background:#f8fafc;border:1px solid var(--border);color:var(--body);}
.btn-primary-custom{background:var(--blue);color:#fff;border:none;border-radius:var(--r-sm);padding:10px 22px;font-size:.84rem;font-weight:700;cursor:pointer;font-family:var(--font);display:inline-flex;align-items:center;gap:7px;transition:background .2s,transform .15s;}
.btn-primary-custom:hover{background:var(--blue-dk);transform:translateY(-1px);}
.btn-soft-danger{background:var(--red-lt);color:var(--red);border:none;border-radius:var(--r-sm);padding:9px 18px;font-size:.84rem;font-weight:700;cursor:pointer;font-family:var(--font);display:inline-flex;align-items:center;gap:6px;transition:background .2s;}
.btn-soft-danger:hover{background:#f6c3cf;}
.btn-ghost-custom{background:transparent;color:var(--muted);border:1.5px solid var(--border);border-radius:var(--r-sm);padding:9px 18px;font-size:.84rem;font-weight:600;cursor:pointer;font-family:var(--font);display:inline-flex;align-items:center;gap:6px;transition:all .2s;}
.btn-ghost-custom:hover{border-color:var(--muted);color:var(--ink);}
.doc-thumb{width:100%;height:140px;object-fit:contain;background:#f8fafc;border:1px solid var(--border);border-radius:var(--r-sm);cursor:pointer;transition:transform .2s;}
.doc-thumb:hover{transform:scale(1.02);}
.doc-label{font-size:.7rem;font-weight:700;text-transform:uppercase;letter-spacing:.4px;color:var(--muted);margin-bottom:6px;}
.doc-lightbox{display:none;position:fixed;inset:0;z-index:9999;background:rgba(10,14,26,.88);align-items:center;justify-content:center;backdrop-filter:blur(4px);}
.doc-lightbox.open{display:flex;}
.doc-lightbox-inner{position:relative;max-width:90vw;max-height:90vh;display:flex;flex-direction:column;align-items:center;}
.doc-lightbox-inner img{max-width:90vw;max-height:82vh;object-fit:contain;border-radius:8px;box-shadow:0 20px 60px rgba(0,0,0,.6);}
.doc-lightbox-label{margin-top:14px;color:rgba(255,255,255,.75);font-size:.8rem;font-weight:600;letter-spacing:.4px;text-transform:uppercase;}
.doc-lightbox-close{position:absolute;top:-14px;right:-14px;width:36px;height:36px;border-radius:50%;background:rgba(255,255,255,.15);border:1.5px solid rgba(255,255,255,.3);color:#fff;font-size:1rem;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .2s;}
.doc-lightbox-close:hover{background:rgba(255,255,255,.3);}
.modal-content{border-radius:var(--r)!important;overflow:hidden;border:none!important;box-shadow:var(--shadow-lg)!important;}
.modal-header-blue{background:linear-gradient(135deg,#1e1b4b,var(--blue))!important;color:#fff!important;}
.fl{display:block;font-size:.7rem;font-weight:600;color:var(--muted);text-transform:uppercase;letter-spacing:.4px;margin-bottom:5px;}
.fi{width:100%;padding:9px 12px;border:1.5px solid var(--border);border-radius:var(--r-sm);font-family:var(--font);font-size:.87rem;color:var(--ink);background:var(--surface);outline:none;transition:border-color .15s,box-shadow .15s;}
.fi:focus{border-color:var(--blue);box-shadow:0 0 0 3px var(--blue-lt);}
</style>
<script src="<?= base_url('assets/js/config.js?v=20261026') ?>"></script>
</head>
<body>
<div id="wrapper">
    <?= view('layouts/topbar'); ?>
    <div class="left-side-menu">
        <div class="h-100" data-simplebar>
            <?= view('layouts/sidemenu'); ?>
            <div class="clearfix"></div>
        </div>
    </div>

    <div class="content-page" style="padding:0 !important;">
        <div class="content" style="padding:0 !important; margin:0 !important;">

            <!-- ═══════════ HERO ═══════════ -->
            <div class="pf-hero">
                <div class="pf-hero-inner">
                    <img class="pf-avatar"
                         src="<?= !empty($addon['picture']) ? base_url($addon['picture']) : '' ?>"
                         onerror="this.src='<?= base_url('assets/images/dummy-image-grey.jpg') ?>'">
                    <div class="pf-identity">
                        <h1 class="pf-name"><?= esc($addon['first_name'] . ' ' . $addon['last_name']) ?></h1>
                        <div class="pf-sub"><?= esc($addon['email']) ?> &nbsp;·&nbsp; <?= esc($addon['mobile']) ?></div>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px;">
                            <span class="pf-chip <?= $status['cls'] ?>"><?= $status['icon'] ?> <?= $status['label'] ?></span>
                            <span class="pf-chip chip-addon">Addon User</span>
                            <span class="pf-chip" style="background:rgba(255,255,255,.12);color:rgba(255,255,255,.85);border:1px solid rgba(255,255,255,.2);">
                                <?= esc($addon['relation']) ?>
                            </span>
                        </div>
                    </div>
                    <div class="pf-header-actions d-none d-lg-flex">
                        <a href="<?= site_url('profile/viewuser/' . $addon['main_user_id'] . '?tab=addon') ?>"
                           class="btn-ghost-custom" style="border-color:rgba(255,255,255,.35);color:#fff;">
                            <i class="uil uil-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- ═══════════ BODY ═══════════ -->
            <div class="pf-body">

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="pf-alert al-info"><span>✅</span><div><?= session()->getFlashdata('success') ?></div></div>
                <?php endif; ?>

                <div class="pf-grid">

                    <!-- ── SIDEBAR ── -->
                    <div>
                        <!-- Summary card -->
                        <div class="pf-card">
                            <div class="pf-card-head">
                                <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-info-circle"></i></span> Summary</h4>
                            </div>
                            <div class="pf-card-body" style="padding-top:8px;padding-bottom:8px;">
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-key-skeleton-alt"></i></div>
                                    <div><div class="info-lbl">Addon ID</div><div class="info-val">#<?= esc($addon['id']) ?></div></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-link-alt"></i></div>
                                    <div><div class="info-lbl">Relation</div><div class="info-val"><?= esc($addon['relation']) ?></div></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-shield-check"></i></div>
                                    <div><div class="info-lbl">Status</div><div class="info-val"><?= $status['label'] ?></div></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-calendar-alt"></i></div>
                                    <div><div class="info-lbl">Added On</div><div class="info-val" style="font-size:.78rem;"><?= date('d M Y', strtotime($addon['created_at'])) ?></div></div>
                                </div>
                            </div>
                        </div>

                        <!-- Primary account card -->
                        <div class="pf-card">
                            <div class="pf-card-head">
                                <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-user"></i></span> Primary Account</h4>
                            </div>
                            <div class="pf-card-body" style="padding-top:8px;padding-bottom:8px;">
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-user-circle"></i></div>
                                    <div><div class="info-lbl">Name</div><div class="info-val"><?= esc($addon['main_user_name'] ?? '—') ?></div></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-envelope"></i></div>
                                    <div><div class="info-lbl">Email</div><div class="info-val" style="font-size:.78rem;"><?= esc($addon['main_user_email'] ?? '—') ?></div></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-phone"></i></div>
                                    <div><div class="info-lbl">Mobile</div><div class="info-val"><?= esc($addon['main_user_mobile'] ?? '—') ?></div></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-qrcode-scan"></i></div>
                                    <div><div class="info-lbl">Ref Code</div><div class="info-val" style="font-family:monospace;"><?= esc($addon['main_user_ref'] ?? '—') ?></div></div>
                                </div>
                                <div style="margin-top:12px;">
                                    <a href="<?= site_url('profile/viewuser/' . $addon['main_user_id'] . '?tab=addon') ?>"
                                       class="btn-ghost-custom" style="width:100%;justify-content:center;font-size:.8rem;">
                                        <i class="uil uil-external-link-alt"></i> View Primary Profile
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Sponsor -->
                        <div class="pf-card">
                            <div class="pf-card-head">
                                <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-sitemap"></i></span> Sponsor</h4>
                            </div>
                            <div class="pf-card-body" style="padding-top:8px;padding-bottom:8px;">
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-user-circle"></i></div>
                                    <div><div class="info-lbl">Sponsor Name</div><div class="info-val"><?= esc($addon['sponsor_name'] ?? '—') ?></div></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-phone"></i></div>
                                    <div><div class="info-lbl">Sponsor Mobile</div><div class="info-val"><?= esc($addon['sponsor_mobile'] ?? '—') ?></div></div>
                                </div>
                                <div class="info-row">
                                    <div class="info-icon"><i class="uil uil-qrcode-scan"></i></div>
                                    <div><div class="info-lbl">Sponsor ID</div><div class="info-val" style="font-family:monospace;"><?= esc($addon['sponsor_id']) ?></div></div>
                                </div>
                            </div>
                        </div>
                    </div><!-- /sidebar -->

                    <!-- ── MAIN ── -->
                    <div>

                        <?php if ((int)$addon['verified'] === 5 && !empty($addon['rejection_reason'])): ?>
                        <div class="pf-alert al-danger">
                            <span>✗</span>
                            <div><strong>Rejected:</strong> <?= esc($addon['rejection_reason']) ?></div>
                        </div>
                        <?php endif; ?>

                        <!-- Personal details -->
                        <div class="pf-card">
                            <div class="pf-card-head">
                                <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-user"></i></span> Personal Details</h4>
                            </div>
                            <div class="pf-card-body">
                                <div class="row g-3">
                                    <?php
                                    $fields = [
                                        ['First Name',   $addon['first_name']],
                                        ['Last Name',    $addon['last_name']],
                                        ['Date of Birth',$addon['date_birth'] ? date('d M Y', strtotime($addon['date_birth'])) : '—'],
                                        ['Gender',       $addon['gender'] ?: '—'],
                                        ['Email',        $addon['email']],
                                        ['Mobile',       $addon['mobile']],
                                        ['Aadhaar',      chunk_split($addon['aadhar'], 4, ' ')],
                                        ['PAN Card',     $addon['pancard']],
                                    ];
                                    foreach ($fields as [$lbl, $val]): ?>
                                    <div class="col-md-4">
                                        <div class="info-lbl"><?= $lbl ?></div>
                                        <div class="info-val" style="margin-top:2px;"><?= esc($val) ?></div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="pf-card">
                            <div class="pf-card-head">
                                <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-map-pin-alt"></i></span> Address</h4>
                            </div>
                            <div class="pf-card-body">
                                <div class="row g-3">
                                    <?php
                                    $states=['AP'=>'Andhra Pradesh','AR'=>'Arunachal Pradesh','AS'=>'Assam','BR'=>'Bihar','CT'=>'Chhattisgarh','GA'=>'Goa','GJ'=>'Gujarat','HR'=>'Haryana','HP'=>'Himachal Pradesh','JK'=>'Jammu & Kashmir','JH'=>'Jharkhand','KA'=>'Karnataka','KL'=>'Kerala','MP'=>'Madhya Pradesh','MH'=>'Maharashtra','MN'=>'Manipur','ML'=>'Meghalaya','MZ'=>'Mizoram','NL'=>'Nagaland','OR'=>'Odisha','PB'=>'Punjab','RJ'=>'Rajasthan','SK'=>'Sikkim','TN'=>'Tamil Nadu','TS'=>'Telangana','TR'=>'Tripura','UK'=>'Uttarakhand','UP'=>'Uttar Pradesh','WB'=>'West Bengal','AN'=>'Andaman & Nicobar','CH'=>'Chandigarh','DD'=>'Dadra & NH and D&D','DL'=>'Delhi','LD'=>'Lakshadweep','PY'=>'Puducherry','LA'=>'Ladakh'];
                                    $addrFields = [
                                        ['Street',  $addon['address'], 'col-12'],
                                        ['City',    $addon['city'],    'col-md-3'],
                                        ['State',   $states[$addon['state']] ?? $addon['state'], 'col-md-4'],
                                        ['Pincode', $addon['pincode'], 'col-md-2'],
                                        ['Country', $addon['country'], 'col-md-3'],
                                    ];
                                    foreach ($addrFields as [$lbl, $val, $cls]): ?>
                                    <div class="<?= $cls ?>">
                                        <div class="info-lbl"><?= $lbl ?></div>
                                        <div class="info-val" style="margin-top:2px;"><?= esc($val ?: '—') ?></div>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Online KYC (Aadhaar OTP + PAN) — run by the add-on's owner or an admin -->
                        <div class="pf-card">
                            <div class="pf-card-body">
                                <?= view('kyc/_panel', [
                                    'kycMode'     => 'addon',
                                    'kycId'       => (int) ($addon['id'] ?? 0),
                                    'kycEntity'   => $addon,
                                    'kycShowBank' => false,
                                ]) ?>
                            </div>
                        </div>

                        <!-- Documents -->
                        <div class="pf-card">
                            <div class="pf-card-head">
                                <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-folder"></i></span> KYC Documents</h4>
                            </div>
                            <div class="pf-card-body">
                                <div class="row g-3">
                                    <?php
                                    $docs = [
                                        ['picture',      'Profile Photo'],
                                        ['aadharfimage', 'Aadhaar Front'],
                                        ['aadharbimage', 'Aadhaar Back'],
                                        ['panimage',     'PAN Card'],
                                    ];
                                    foreach ($docs as [$field, $label]):
                                        $src = !empty($addon[$field]) ? base_url($addon[$field]) : '';
                                    ?>
                                    <div class="col-md-3">
                                        <div class="doc-label"><?= $label ?></div>
                                        <?php if ($src): ?>
                                            <img src="<?= $src ?>" class="doc-thumb"
                                                 onclick="openLightbox('<?= $src ?>','<?= $label ?>')"
                                                 onerror="this.parentElement.innerHTML='<div style=\'height:140px;display:flex;align-items:center;justify-content:center;color:var(--faint);font-size:.75rem;border:1px dashed var(--border);border-radius:8px;\'>Not available</div>'">
                                        <?php else: ?>
                                            <div style="height:140px;display:flex;align-items:center;justify-content:center;color:var(--faint);font-size:.75rem;border:1px dashed var(--border);border-radius:8px;">
                                                Not uploaded
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>

                        <!-- Notes -->
                        <?php if (!empty($addon['notes'])): ?>
                        <div class="pf-card">
                            <div class="pf-card-head">
                                <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-notes"></i></span> Notes</h4>
                            </div>
                            <div class="pf-card-body" style="font-size:.88rem;color:var(--body);">
                                <?= nl2br(esc($addon['notes'])) ?>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Admin Actions -->
                        <div class="pf-card">
                            <div class="pf-card-head">
                                <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-cog"></i></span> Admin Actions</h4>
                            </div>
                            <div class="pf-card-body">
                                <?php if ((int)$addon['verified'] === 0): ?>
                                <div class="pf-alert al-warn" style="margin-bottom:16px;">
                                    <span>⏳</span>
                                    <div><strong>Pending Review.</strong> Approve or reject this addon user below.</div>
                                </div>
                                <?php elseif ((int)$addon['verified'] === 1): ?>
                                <div class="pf-alert al-info" style="margin-bottom:16px;">
                                    <span>✓</span>
                                    <div><strong>Approved.</strong> This addon user has been approved.</div>
                                </div>
                                <?php endif; ?>
                                <div class="d-flex flex-wrap gap-2">
                                    <?php if ((int)$addon['verified'] !== 1): ?>
                                    <button class="btn-primary-custom" id="btnApprove" data-id="<?= $addon['id'] ?>"
                                            style="background:#43a88f;box-shadow:0 4px 14px rgba(67,168,143,.3);">
                                        <i class="uil uil-check-circle"></i> Approve
                                    </button>
                                    <?php endif; ?>
                                    <?php if ((int)$addon['verified'] !== 5): ?>
                                    <button class="btn-soft-danger" id="btnReject" data-id="<?= $addon['id'] ?>">
                                        <i class="uil uil-times-circle"></i> Reject
                                    </button>
                                    <?php endif; ?>
                                    <button class="btn-soft-danger" id="btnDelete" data-id="<?= $addon['id'] ?>"
                                            style="margin-left:auto;">
                                        <i class="uil uil-trash-alt"></i> Delete
                                    </button>
                                </div>
                            </div>
                        </div>

                    </div><!-- /main -->
                </div><!-- /grid -->
            </div><!-- /body -->
        </div>
        <?= view('layouts/adminfooter.php') ?>
    </div>
</div>

<!-- Reject Modal -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-blue">
                <h5 class="modal-title text-white" style="font-size:.95rem;font-weight:700;font-family:var(--font);">
                    <i class="uil uil-times-circle me-2"></i>Reject Addon User
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" style="padding:20px;">
                <label class="fl" style="margin-bottom:8px;">Rejection Reason *</label>
                <textarea id="rejectReason" class="fi" rows="3" required
                          placeholder="Explain why this addon user is being rejected…"
                          style="resize:vertical;background:#fff;"></textarea>
            </div>
            <div class="modal-footer" style="border-top:1px solid var(--border);padding:14px 20px;gap:8px;">
                <button type="button" class="btn-ghost-custom" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn-soft-danger" id="btnRejectConfirm">
                    <i class="uil uil-times-circle"></i> Confirm Reject
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Lightbox -->
<div class="doc-lightbox" id="docLightbox" onclick="closeLightbox(event)">
    <div class="doc-lightbox-inner">
        <button class="doc-lightbox-close" onclick="closeLightbox(null)">✕</button>
        <img id="docLightboxImg" src="" alt="">
        <div class="doc-lightbox-label" id="docLightboxLabel"></div>
    </div>
</div>

<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
const CSRF_NAME = '<?= csrf_token() ?>';
let   CSRF_HASH = '<?= csrf_hash() ?>';

function postJson(url, body) {
    body[CSRF_NAME] = CSRF_HASH;
    return fetch(url, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
        body: JSON.stringify(body)
    }).then(r => r.json()).then(d => { if (d.csrf) CSRF_HASH = d.csrf; return d; });
}

// Approve
document.getElementById('btnApprove')?.addEventListener('click', function() {
    const id = this.dataset.id;
    Swal.fire({
        title: 'Approve Addon User?',
        text: 'This will mark the addon user as approved.',
        icon: 'question', showCancelButton: true,
        confirmButtonText: 'Yes, Approve', confirmButtonColor: '#43a88f'
    }).then(r => {
        if (!r.isConfirmed) return;
        postJson('<?= site_url('profile/addon/approve') ?>', { id })
        .then(d => {
            if (d.status === 'success') Swal.fire('Approved!', d.message, 'success').then(() => location.reload());
            else Swal.fire('Error', d.message, 'error');
        });
    });
});

// Reject — open modal
document.getElementById('btnReject')?.addEventListener('click', function() {
    document.getElementById('rejectReason').value = '';
    new bootstrap.Modal(document.getElementById('rejectModal')).show();
});
document.getElementById('btnRejectConfirm')?.addEventListener('click', function() {
    const id     = document.getElementById('btnReject').dataset.id;
    const reason = document.getElementById('rejectReason').value.trim();
    if (!reason) { alert('Please enter a rejection reason.'); return; }
    postJson('<?= site_url('profile/addon/reject') ?>', { id, reason })
    .then(d => {
        if (d.status === 'success') {
            bootstrap.Modal.getInstance(document.getElementById('rejectModal')).hide();
            Swal.fire('Rejected', d.message, 'info').then(() => location.reload());
        } else Swal.fire('Error', d.message, 'error');
    });
});

// Delete
document.getElementById('btnDelete')?.addEventListener('click', function() {
    const id = this.dataset.id;
    Swal.fire({
        title: 'Delete Addon User?',
        text: 'This action cannot be undone.',
        icon: 'warning', showCancelButton: true,
        confirmButtonText: 'Yes, Delete', confirmButtonColor: '#dd5c7a'
    }).then(r => {
        if (!r.isConfirmed) return;
        postJson('<?= site_url('profile/addon/delete') ?>', { id })
        .then(d => {
            if (d.status === 'success') {
                Swal.fire('Deleted', d.message, 'success')
                .then(() => window.location.href = '<?= site_url('profile/addon/list') ?>');
            } else Swal.fire('Error', d.message, 'error');
        });
    });
});

// Lightbox
function openLightbox(src, label) {
    document.getElementById('docLightboxImg').src   = src;
    document.getElementById('docLightboxLabel').textContent = label;
    document.getElementById('docLightbox').classList.add('open');
    document.body.style.overflow = 'hidden';
}
function closeLightbox(e) {
    if (e && e.target !== document.getElementById('docLightbox')) return;
    document.getElementById('docLightbox').classList.remove('open');
    document.getElementById('docLightboxImg').src = '';
    document.body.style.overflow = '';
}
document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(null); });
</script>
</body>
</html>