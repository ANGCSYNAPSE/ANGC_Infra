<?php // app/Views/addon_users/add.php
/**
 * Add Addon User
 * Design matches profile/index.php design system exactly.
 * Variables: $main_user (array), $relations (array), $csrf_token, $csrf_hash
 */
?>
<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/libs/flatpickr/flatpickr.min.css') ?>" rel="stylesheet"/>
<link href="<?= base_url('assets/css/icons.min.css') ?>" rel="stylesheet"/>
<link href="<?= base_url('assets/css/app.min.css') ?>" rel="stylesheet" id="app-default-stylesheet"/>
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Lora:wght@500;600&display=swap" rel="stylesheet"/>

<style>
/* ── Design tokens (same as profile/index.php) ── */
:root {
    --ink:       #0f172a; --body:   #334155; --muted:  #64748b; --faint: #94a3b8;
    --border:    #e2e8f0; --bg:     #f1f5f9; --surface:#ffffff;
    --blue:      #333333; --blue-lt:#fdeee9; --blue-dk:#d94a2b; --blue-mid:#333333;
    --green:     #43a88f; --green-lt:#e7f6f1;
    --amber:     #e2b84d; --amber-lt:#fbf3dd;
    --red:       #dd5c7a; --red-lt: #fdecf0;
    --r:12px; --r-sm:8px; --r-xs:6px;
    --shadow:    0 1px 2px rgba(15,23,42,.05), 0 4px 12px rgba(15,23,42,.06);
    --shadow-md: 0 4px 6px rgba(15,23,42,.05), 0 10px 28px rgba(15,23,42,.09);
    --font: 'Plus Jakarta Sans', sans-serif;
    --font-serif: 'Lora', serif;
}
*, *::before, *::after { box-sizing:border-box; margin:0; padding:0; }
body { background:var(--bg) !important; font-family:var(--font) !important; color:var(--body); }

/* Hero */
.pf-hero {
    background: linear-gradient(135deg, #1e1b4b 0%, #312e81 40%, #d94a2b 70%, #333333 100%);
    position:relative; overflow:hidden; padding:36px 32px 28px;
}
.pf-hero::before {
    content:''; position:absolute; inset:0; pointer-events:none;
    background: radial-gradient(ellipse 55% 120% at 5% 60%, rgba(51,51,51,.30) 0%,transparent 65%),
                radial-gradient(ellipse 40% 70% at 90% 10%, rgba(165,180,252,.20) 0%,transparent 55%);
}
.pf-hero-inner { position:relative; z-index:1; display:flex; align-items:center; gap:22px; flex-wrap:wrap; }
.pf-identity { flex:1; min-width:0; }
.pf-name { font-family:var(--font-serif); font-size:1.5rem; font-weight:600; color:#fff; line-height:1.2; margin:0 0 4px; }
.pf-sub  { font-size:.82rem; color:rgba(255,255,255,.72); margin:0 0 10px; }
.pf-chip { font-size:.68rem; font-weight:700; letter-spacing:.3px; text-transform:uppercase;
           padding:4px 12px; border-radius:20px; display:inline-flex; align-items:center; gap:4px;
           backdrop-filter:blur(4px); }
.chip-addon  { background:rgba(56,189,248,.2); color:#7dd3fc; border:1px solid rgba(125,211,252,.3); }
.chip-main   { background:rgba(192,132,252,.2); color:#e9d5ff; border:1px solid rgba(233,213,255,.3); }
.pf-header-actions { display:flex; align-items:center; gap:10px; flex-shrink:0; margin-left:auto; }

/* Body layout */
.pf-body { max-width:960px; margin:0 auto; padding:28px 28px 80px; }

/* Cards */
.pf-card { background:var(--surface); border:1px solid var(--border); border-radius:var(--r);
           box-shadow:var(--shadow); margin-bottom:16px; overflow:hidden; }
.pf-card-head { padding:15px 18px 14px; border-bottom:1px solid var(--border);
                display:flex; align-items:center; justify-content:space-between; }
.pf-card-title { font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.7px;
                 color:var(--ink); margin:0; display:flex; align-items:center; gap:8px; }
.pf-card-title .ct-icon { width:24px; height:24px; background:var(--blue-lt); color:var(--blue);
                           border-radius:var(--r-xs); display:flex; align-items:center;
                           justify-content:center; font-size:.8rem; }
.pf-card-body { padding:18px; }

/* Form fields */
.fl { display:block; font-size:.7rem; font-weight:600; color:var(--muted);
      text-transform:uppercase; letter-spacing:.4px; margin-bottom:5px; }
.fi { width:100%; padding:9px 12px; border:1.5px solid var(--border); border-radius:var(--r-sm);
      font-family:var(--font); font-size:.87rem; color:var(--ink); background:var(--surface);
      outline:none; transition:border-color .15s, box-shadow .15s; }
.fi:focus { border-color:var(--blue); box-shadow:0 0 0 3px var(--blue-lt); }
.fi-select { appearance:none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='10' height='10' viewBox='0 0 10 10'%3E%3Cpath fill='%2364748b' d='M5 7L0 2h10z'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 12px center; padding-right:32px; }

/* Form divider */
.form-divider { font-size:.7rem; font-weight:700; text-transform:uppercase; letter-spacing:.8px;
                color:var(--blue); display:flex; align-items:center; gap:10px;
                margin-bottom:14px; margin-top:6px; }
.form-divider::after { content:''; flex:1; height:1px; background:var(--blue-lt); }

/* Alerts */
.pf-alert { border-radius:var(--r-sm); padding:12px 16px; display:flex; gap:11px;
            align-items:flex-start; font-size:.82rem; margin-bottom:16px; line-height:1.5; }
.al-warn    { background:var(--amber-lt); border:1px solid #f0dba3; color:#8a6414; }
.al-danger  { background:var(--red-lt);   border:1px solid #f6c3cf; color:#b23a57; }
.al-info    { background:var(--green-lt); border:1px solid #6ee7b7; color:#064e3b; }
.al-neutral { background:#f8fafc;         border:1px solid var(--border); color:var(--body); }

/* Buttons */
.btn-primary-custom {
    background:var(--blue); color:#fff; border:none; border-radius:var(--r-sm);
    padding:10px 22px; font-size:.84rem; font-weight:700; cursor:pointer;
    font-family:var(--font); letter-spacing:.2px;
    display:inline-flex; align-items:center; gap:7px;
    transition:background .2s, transform .15s, box-shadow .2s;
}
.btn-primary-custom:hover { background:var(--blue-dk); transform:translateY(-1px); }
.btn-ghost-custom {
    background:transparent; color:var(--muted); border:1.5px solid var(--border);
    border-radius:var(--r-sm); padding:9px 18px; font-size:.84rem; font-weight:600;
    cursor:pointer; font-family:var(--font);
    display:inline-flex; align-items:center; gap:6px; transition:all .2s;
}
.btn-ghost-custom:hover { border-color:var(--muted); color:var(--ink); }

/* Document upload zones */
.doc-upload-zone {
    border:2px dashed var(--border); border-radius:var(--r-sm);
    padding:20px 14px; text-align:center; cursor:pointer;
    transition:border-color .2s, background .2s; background:#fafafa;
    position:relative;
}
.doc-upload-zone:hover { border-color:var(--blue); background:var(--blue-lt); }
.doc-upload-zone input[type="file"] {
    position:absolute; inset:0; width:100%; height:100%; opacity:0; cursor:pointer;
}
.doc-upload-zone .duz-icon { font-size:2rem; color:var(--faint); margin-bottom:8px; }
.doc-upload-zone .duz-lbl  { font-size:.72rem; font-weight:700; text-transform:uppercase;
                               letter-spacing:.4px; color:var(--ink); margin-bottom:3px; }
.doc-upload-zone .duz-hint { font-size:.68rem; color:var(--faint); }
.doc-upload-zone .duz-preview { max-width:100%; max-height:110px; object-fit:contain;
                                  display:none; margin:8px auto 0; border-radius:4px; }

/* Relation badge selector */
.relation-grid { display:flex; flex-wrap:wrap; gap:8px; }
.relation-opt  { position:relative; }
.relation-opt input[type="radio"] { position:absolute; opacity:0; width:0; height:0; }
.relation-opt label {
    display:inline-flex; align-items:center; gap:5px;
    padding:7px 14px; border-radius:20px; font-size:.78rem; font-weight:600;
    border:1.5px solid var(--border); color:var(--muted); background:var(--surface);
    cursor:pointer; transition:all .15s; white-space:nowrap;
}
.relation-opt label:hover { border-color:var(--blue); color:var(--blue); }
.relation-opt input:checked + label {
    background:var(--blue); color:#fff; border-color:var(--blue);
    box-shadow:0 2px 8px rgba(51,51,51,.3);
}

/* Main user info strip */
.main-user-strip {
    background:linear-gradient(135deg, #1e1b4b, #d94a2b);
    border-radius:var(--r-sm); padding:14px 18px;
    display:flex; align-items:center; gap:14px; color:#fff; margin-bottom:20px;
}
.mus-avatar { width:44px; height:44px; border-radius:50%; border:2px solid rgba(255,255,255,.5);
              object-fit:cover; flex-shrink:0; background:rgba(255,255,255,.1); }
.mus-name   { font-weight:700; font-size:.95rem; color:#fff; }
.mus-meta   { font-size:.75rem; color:rgba(255,255,255,.65); margin-top:1px; }
.mus-badge  { margin-left:auto; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25);
              border-radius:12px; padding:4px 12px; font-size:.72rem; font-weight:700;
              color:rgba(255,255,255,.9); white-space:nowrap; }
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
                    <div class="pf-identity">
                        <h1 class="pf-name"><i class="uil uil-user-plus" style="margin-right:8px;opacity:.8;"></i>Add Addon User</h1>
                        <div class="pf-sub">Associate / Family Member · Shares same sponsor as primary user</div>
                        <div style="display:flex;gap:6px;flex-wrap:wrap;margin-top:8px;">
                            <span class="pf-chip chip-addon">Addon User</span>
                            <span class="pf-chip chip-main">For: <?= esc($main_user['first_name'] . ' ' . $main_user['last_name']) ?></span>
                        </div>
                    </div>
                    <div class="pf-header-actions d-none d-lg-flex">
                        <a href="<?= site_url('profile/viewuser/' . $main_user['id'] . '?tab=addon') ?>" class="btn-ghost-custom" style="border-color:rgba(255,255,255,.35);color:#fff;">
                            <i class="uil uil-arrow-left"></i> Back to Profile
                        </a>
                    </div>
                </div>
            </div>

            <!-- ═══════════ BODY ═══════════ -->
            <div class="pf-body">

                <!-- Flash messages -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="pf-alert al-info"><span style="font-size:1rem;">✅</span><div><?= session()->getFlashdata('success') ?></div></div>
                <?php endif; ?>
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="pf-alert al-danger"><span style="font-size:1rem;">❌</span><div><?= session()->getFlashdata('error') ?></div></div>
                <?php endif; ?>
                <?php if (session()->has('errors')): ?>
                    <div class="pf-alert al-danger">
                        <span style="font-size:1rem;">⚠️</span>
                        <div><strong>Please fix the following:</strong><ul style="margin:6px 0 0 14px;padding:0;">
                            <?php foreach ((array)session('errors') as $err): ?>
                                <li style="margin-bottom:3px;"><?= esc($err) ?></li>
                            <?php endforeach; ?>
                        </ul></div>
                    </div>
                <?php endif; ?>

                <!-- Main user strip -->
                <div class="main-user-strip">
                    <img class="mus-avatar"
                         src="<?= esc($main_user['picture'] ?? '') ?>"
                         onerror="this.src='<?= base_url('assets/images/dummy-image-grey.jpg') ?>'">
                    <div>
                        <div class="mus-name"><?= esc($main_user['first_name'] . ' ' . $main_user['last_name']) ?></div>
                        <div class="mus-meta"><?= esc($main_user['email']) ?> &nbsp;·&nbsp; <?= esc($main_user['mobile']) ?></div>
                    </div>
                    <div class="mus-badge">Ref: <?= esc($main_user['ref_code'] ?? '—') ?></div>
                </div>

                <form action="<?= site_url('profile/addon/store') ?>" method="post" enctype="multipart/form-data" id="addonForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="main_user_id" value="<?= $main_user['id'] ?>">

                    <!-- ── 1. RELATION ── -->
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <h4 class="pf-card-title">
                                <span class="ct-icon"><i class="uil uil-link-alt"></i></span>
                                Relationship to Primary Member
                            </h4>
                        </div>
                        <div class="pf-card-body">
                            <label class="fl" style="margin-bottom:10px;">Select Relation *</label>
                            <div class="relation-grid">
                                <?php
                                $old_relation = old('relation', '');
                                foreach ($relations as $rel): ?>
                                <div class="relation-opt">
                                    <input type="radio" name="relation" id="rel_<?= $rel ?>"
                                           value="<?= $rel ?>" <?= ($old_relation === $rel) ? 'checked' : '' ?> required>
                                    <label for="rel_<?= $rel ?>"><?= esc($rel) ?></label>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- ── 2. PERSONAL DETAILS ── -->
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <h4 class="pf-card-title">
                                <span class="ct-icon"><i class="uil uil-user"></i></span>
                                Personal Details <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--faint);font-size:.68rem;margin-left:4px;">(As per Aadhaar)</span>
                            </h4>
                        </div>
                        <div class="pf-card-body">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="fl">First Name *</label>
                                    <input class="fi" type="text" name="first_name" required placeholder="First Name"
                                           value="<?= esc(old('first_name', '')) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="fl">Last Name *</label>
                                    <input class="fi" type="text" name="last_name" required placeholder="Last Name"
                                           value="<?= esc(old('last_name', '')) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="fl">Date of Birth</label>
                                    <input class="fi" type="date" name="date_birth" id="date_birth"
                                           value="<?= esc(old('date_birth', '')) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="fl">Gender</label>
                                    <select class="fi fi-select" name="gender">
                                        <option value="">— Select —</option>
                                        <?php foreach (['Male','Female','Other'] as $g): ?>
                                            <option value="<?= $g ?>" <?= old('gender') == $g ? 'selected' : '' ?>><?= $g ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="fl">Email *</label>
                                    <input class="fi" type="email" name="email" required placeholder="Email address"
                                           value="<?= esc(old('email', '')) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="fl">Mobile *</label>
                                    <input class="fi" type="tel" name="mobile" required placeholder="10-digit mobile"
                                           maxlength="15" value="<?= esc(old('mobile', '')) ?>"
                                           onkeypress="return /[0-9+]/.test(String.fromCharCode(event.charCode))">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── 3. KYC ── -->
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <h4 class="pf-card-title">
                                <span class="ct-icon"><i class="uil uil-postcard"></i></span>
                                KYC Details
                            </h4>
                        </div>
                        <div class="pf-card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="fl">Aadhaar Number *</label>
                                    <input class="fi" type="text" name="aadhar" required
                                           placeholder="12-digit Aadhaar" maxlength="12"
                                           onkeypress="return /[0-9]/.test(String.fromCharCode(event.charCode))"
                                           value="<?= esc(old('aadhar', '')) ?>">
                                </div>
                                <div class="col-md-6">
                                    <label class="fl">PAN Card Number *</label>
                                    <input class="fi" type="text" name="pancard" required
                                           placeholder="10-char PAN" maxlength="10"
                                           style="text-transform:uppercase;"
                                           value="<?= esc(old('pancard', '')) ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── 4. ADDRESS ── -->
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <h4 class="pf-card-title">
                                <span class="ct-icon"><i class="uil uil-map-pin-alt"></i></span>
                                Address <span style="font-weight:400;text-transform:none;letter-spacing:0;color:var(--faint);font-size:.68rem;margin-left:4px;">(As per Aadhaar)</span>
                            </h4>
                        </div>
                        <div class="pf-card-body">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="fl">Street Address *</label>
                                    <input class="fi" type="text" name="address" required placeholder="Full address"
                                           value="<?= esc(old('address', '')) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="fl">City *</label>
                                    <input class="fi" type="text" name="city" required placeholder="City"
                                           value="<?= esc(old('city', '')) ?>">
                                </div>
                                <div class="col-md-4">
                                    <label class="fl">State *</label>
                                    <select class="fi fi-select" name="state" required>
                                        <option value="" disabled>Choose state…</option>
                                        <?php
                                        $states=['AP'=>'Andhra Pradesh','AR'=>'Arunachal Pradesh','AS'=>'Assam','BR'=>'Bihar','CT'=>'Chhattisgarh','GA'=>'Goa','GJ'=>'Gujarat','HR'=>'Haryana','HP'=>'Himachal Pradesh','JK'=>'Jammu & Kashmir','JH'=>'Jharkhand','KA'=>'Karnataka','KL'=>'Kerala','MP'=>'Madhya Pradesh','MH'=>'Maharashtra','MN'=>'Manipur','ML'=>'Meghalaya','MZ'=>'Mizoram','NL'=>'Nagaland','OR'=>'Odisha','PB'=>'Punjab','RJ'=>'Rajasthan','SK'=>'Sikkim','TN'=>'Tamil Nadu','TS'=>'Telangana','TR'=>'Tripura','UK'=>'Uttarakhand','UP'=>'Uttar Pradesh','WB'=>'West Bengal','AN'=>'Andaman & Nicobar','CH'=>'Chandigarh','DD'=>'Dadra & NH and D&D','DL'=>'Delhi','LD'=>'Lakshadweep','PY'=>'Puducherry','LA'=>'Ladakh'];
                                        $oldState = old('state', '');
                                        foreach ($states as $c => $n): ?>
                                            <option value="<?= $c ?>" <?= $oldState == $c ? 'selected' : '' ?>><?= $n ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="fl">Pincode *</label>
                                    <input class="fi" type="text" name="pincode" required
                                           placeholder="6-digit" minlength="6" maxlength="6"
                                           value="<?= esc(old('pincode', '')) ?>">
                                </div>
                                <div class="col-md-2">
                                    <label class="fl">Country</label>
                                    <input class="fi" type="text" name="country" value="<?= esc(old('country', 'IN')) ?>">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- ── 5. DOCUMENTS ── -->
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <h4 class="pf-card-title">
                                <span class="ct-icon"><i class="uil uil-folder-upload"></i></span>
                                KYC Documents
                            </h4>
                        </div>
                        <div class="pf-card-body">
                            <div class="pf-alert al-neutral" style="margin-bottom:18px;">
                                <span style="font-size:1rem;">📎</span>
                                <div>Upload clear photos or scans. Accepted: JPG, PNG, WEBP · Max 2 MB each.</div>
                            </div>
                            <div class="row g-3">

                                <!-- Profile Photo -->
                                <div class="col-md-3">
                                    <label class="fl">Profile Photo</label>
                                    <div class="doc-upload-zone" onclick="document.getElementById('up_picture').click()">
                                        <input type="file" id="up_picture" name="picture"
                                               accept="image/jpeg,image/png,image/webp"
                                               onchange="previewDoc(this,'prev_picture')">
                                        <div class="duz-icon"><i class="uil uil-user-circle"></i></div>
                                        <div class="duz-lbl">Profile Photo</div>
                                        <div class="duz-hint">Optional</div>
                                        <img id="prev_picture" class="duz-preview">
                                    </div>
                                </div>

                                <!-- Aadhaar Front -->
                                <div class="col-md-3">
                                    <label class="fl">Aadhaar Front *</label>
                                    <div class="doc-upload-zone" onclick="document.getElementById('up_aadharfimage').click()">
                                        <input type="file" id="up_aadharfimage" name="aadharfimage" required
                                               accept="image/jpeg,image/png,image/webp"
                                               onchange="previewDoc(this,'prev_aadharfimage')">
                                        <div class="duz-icon"><i class="uil uil-postcard"></i></div>
                                        <div class="duz-lbl">Aadhaar Front</div>
                                        <div class="duz-hint">Required</div>
                                        <img id="prev_aadharfimage" class="duz-preview">
                                    </div>
                                </div>

                                <!-- Aadhaar Back -->
                                <div class="col-md-3">
                                    <label class="fl">Aadhaar Back *</label>
                                    <div class="doc-upload-zone" onclick="document.getElementById('up_aadharbimage').click()">
                                        <input type="file" id="up_aadharbimage" name="aadharbimage" required
                                               accept="image/jpeg,image/png,image/webp"
                                               onchange="previewDoc(this,'prev_aadharbimage')">
                                        <div class="duz-icon"><i class="uil uil-card-atm"></i></div>
                                        <div class="duz-lbl">Aadhaar Back</div>
                                        <div class="duz-hint">Required</div>
                                        <img id="prev_aadharbimage" class="duz-preview">
                                    </div>
                                </div>

                                <!-- PAN -->
                                <div class="col-md-3">
                                    <label class="fl">PAN Card *</label>
                                    <div class="doc-upload-zone" onclick="document.getElementById('up_panimage').click()">
                                        <input type="file" id="up_panimage" name="panimage" required
                                               accept="image/jpeg,image/png,image/webp"
                                               onchange="previewDoc(this,'prev_panimage')">
                                        <div class="duz-icon"><i class="uil uil-bill"></i></div>
                                        <div class="duz-lbl">PAN Card</div>
                                        <div class="duz-hint">Required</div>
                                        <img id="prev_panimage" class="duz-preview">
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    <!-- ── 6. NOTES ── -->
                    <div class="pf-card">
                        <div class="pf-card-head">
                            <h4 class="pf-card-title"><span class="ct-icon"><i class="uil uil-notes"></i></span> Internal Notes</h4>
                        </div>
                        <div class="pf-card-body">
                            <label class="fl">Notes <span style="font-weight:400;text-transform:none;letter-spacing:0;">(optional, admin-only)</span></label>
                            <textarea class="fi" name="notes" rows="3"
                                      placeholder="Any internal notes about this addon user…"
                                      style="resize:vertical;"><?= esc(old('notes', '')) ?></textarea>
                        </div>
                    </div>

                    <!-- ── SUBMIT ── -->
                    <div style="display:flex; gap:12px; justify-content:flex-end; margin-top:4px;">
                        <a href="<?= site_url('profile/viewuser/' . $main_user['id'] . '?tab=addon') ?>" class="btn-ghost-custom">
                            <i class="uil uil-times"></i> Cancel
                        </a>
                        <button type="submit" class="btn-primary-custom" id="submitBtn">
                            <i class="uil uil-user-plus"></i> Add Addon User
                        </button>
                    </div>

                </form>
            </div><!-- /pf-body -->

        </div><!-- /content -->
        <?= view('layouts/adminfooter.php') ?>
    </div><!-- /content-page -->
</div><!-- /#wrapper -->

<!-- Vendor + App JS -->
<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
// Preview uploaded document image
function previewDoc(input, previewId) {
    const img = document.getElementById(previewId);
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            img.src = e.target.result;
            img.style.display = 'block';
            // Hide upload icon & labels in same zone
            const zone = input.closest('.doc-upload-zone');
            zone.querySelector('.duz-icon').style.display = 'none';
            zone.querySelector('.duz-lbl').style.display  = 'none';
            zone.querySelector('.duz-hint').style.display = 'none';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// DOB max = 18 years ago
document.addEventListener('DOMContentLoaded', function() {
    const dob = document.getElementById('date_birth');
    if (dob) {
        const d = new Date(); d.setFullYear(d.getFullYear() - 18);
        dob.max = d.toISOString().split('T')[0];
        dob.min = '1920-01-01';
    }
});

// PAN uppercase
document.querySelector('[name="pancard"]')?.addEventListener('input', function() {
    this.value = this.value.toUpperCase();
});

// Submit guard
document.getElementById('addonForm').addEventListener('submit', function(e) {
    const rel = document.querySelector('input[name="relation"]:checked');
    if (!rel) {
        e.preventDefault();
        alert('Please select a relationship.');
        return;
    }
    const btn = document.getElementById('submitBtn');
    btn.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Saving…';
    btn.disabled = true;
});
</script>
</body>
</html>