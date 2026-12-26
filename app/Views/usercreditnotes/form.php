<?= view('layouts/header'); ?>
<link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
<link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
<link rel="stylesheet" href="<?= base_url('assets/css/bootstrap-icons.min.css') ?>">
<script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
<style>
    .ucn-balance { background: linear-gradient(135deg,#1f7a64,#43a88f); color:#fff; border-radius:12px; padding:18px 22px; }
    .ucn-balance .amt { font-size:1.8rem; font-weight:800; }
    .ucn-search-results { border:1px solid #e2e8f0; border-radius:8px; margin-top:4px; max-height:260px; overflow:auto; display:none; }
    .ucn-result { padding:9px 12px; cursor:pointer; border-bottom:1px solid #f1f5f9; }
    .ucn-result:last-child { border-bottom:none; }
    .ucn-result:hover { background:#f8fafc; }
    .ucn-result .nm { font-weight:600; color:#0f172a; }
    .ucn-result .meta { font-size:.78rem; color:#64748b; }
    .ucn-badge-ok { background:#e7f6f1; color:#1f7a64; }
    .ucn-badge-no { background:#fdecf0; color:#b23a57; }
    .ucn-chosen { background:#fdeee9; border:1px solid #fbd5cb; border-radius:8px; padding:12px 14px; display:none; }
</style>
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

    <div class="content-page">
        <div class="content">
            <div class="container-fluid">

                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box">
                            <h4 class="page-title">Create Credit Note</h4>
                            <div class="page-title-right">
                                <a href="<?= site_url('usercreditnotes') ?>" class="btn btn-sm btn-outline-secondary">
                                    <i class="bi bi-list-ul me-1"></i> My Credit Notes
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <?= view('layouts/_alerts') ?>

                <div class="row justify-content-center">
                    <div class="col-lg-7">

                        <div class="ucn-balance mb-3 d-flex align-items-center justify-content-between flex-wrap">
                            <div>
                                <div style="opacity:.85;font-size:.72rem;text-transform:uppercase;letter-spacing:.5px;">Available to issue</div>
                                <div class="amt">₹ <?= number_format((float) $available, 2) ?></div>
                            </div>
                            <div style="font-size:.78rem;opacity:.9;max-width:280px;text-align:right;">
                                You can issue a credit note for any amount up to this balance to a member of your team.
                            </div>
                        </div>

                        <div class="card">
                            <div class="card-body">
                                <?php if ((float) $available <= 0): ?>
                                    <div class="alert alert-warning mb-0">
                                        <i class="bi bi-exclamation-triangle me-1"></i>
                                        You have no available withdrawal balance to issue a credit note right now.
                                    </div>
                                <?php else: ?>
                                <form method="POST" action="<?= site_url('usercreditnotes/store') ?>" id="ucnForm">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="recipient_id" id="recipient_id" value="">

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Credit Note Code</label>
                                        <input type="text" class="form-control" value="<?= esc($next_code) ?>" readonly>
                                        <small class="text-muted">Auto-generated. The final code is assigned on save.</small>
                                    </div>

                                    <div class="mb-3 position-relative">
                                        <label class="form-label fw-semibold">Team Member <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="ucnSearch" autocomplete="off"
                                               placeholder="Search your team by name, email or ref code…">
                                        <div class="ucn-search-results" id="ucnResults"></div>
                                        <div class="ucn-chosen mt-2" id="ucnChosen">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <div class="fw-semibold" id="ucnChosenName"></div>
                                                    <div class="text-muted small" id="ucnChosenMeta"></div>
                                                </div>
                                                <button type="button" class="btn btn-sm btn-link text-danger p-0" id="ucnClear">Change</button>
                                            </div>
                                        </div>
                                        <small class="text-muted">Only members of your own team can be selected.</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Amount (₹) <span class="text-danger">*</span></label>
                                        <input type="number" step="0.01" min="1" max="<?= esc($available) ?>"
                                               class="form-control" name="value" id="ucnValue"
                                               placeholder="Up to <?= number_format((float) $available, 2) ?>" required>
                                        <small class="text-muted">Cannot exceed your available balance of ₹<?= number_format((float) $available, 2) ?>.</small>
                                    </div>

                                    <div class="mb-3">
                                        <label class="form-label fw-semibold">Expiry Date <span class="text-danger">*</span></label>
                                        <input type="date" class="form-control" name="expiry" id="ucnExpiry"
                                               value="<?= esc($default_expiry) ?>" min="<?= date('Y-m-d') ?>" required>
                                    </div>

                                    <button type="submit" class="btn btn-success" id="ucnSubmit">
                                        <i class="bi bi-plus-circle me-1"></i> Issue Credit Note
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
        <?= view('layouts/footer.php') ?>
    </div>
</div>

<?= view('layouts/offcanvas'); ?>
<script src="<?=site_url("assets/js/vendor.min.js")?>"></script>
<script src="<?=site_url("assets/js/app.js?v=20261026")?>"></script>
<script>
"use strict";
(function () {
    const AVAILABLE = <?= json_encode((float) $available) ?>;
    const searchInput = document.getElementById('ucnSearch');
    const resultsBox  = document.getElementById('ucnResults');
    const chosenBox   = document.getElementById('ucnChosen');
    const chosenName  = document.getElementById('ucnChosenName');
    const chosenMeta  = document.getElementById('ucnChosenMeta');
    const recipientId = document.getElementById('recipient_id');
    const clearBtn    = document.getElementById('ucnClear');
    const form        = document.getElementById('ucnForm');
    const valueInput  = document.getElementById('ucnValue');

    if (!form) return;

    let timer = null;

    function renderResults(members) {
        resultsBox.innerHTML = '';
        members.forEach(m => {
            const row = document.createElement('div');
            row.className = 'ucn-result';
            const badge = m.cn_eligible
                ? '<span class="badge ucn-badge-ok">' + m.cn_label + '</span>'
                : '<span class="badge ucn-badge-no">' + m.cn_label + '</span>';
            const h = v => String(v ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';');   // member text, not HTML
            row.innerHTML = '<div class="d-flex justify-content-between align-items-center">'
                + '<div><div class="nm">' + h(m.name) + '</div>'
                + '<div class="meta">' + h(m.ref_code) + ' · ' + h(m.email) + '</div></div>'
                + badge + '</div>';
            if (!m.cn_eligible) {
                row.style.opacity = '.55';
                row.title = 'This member is not eligible for a new credit note right now.';
            } else {
                row.addEventListener('click', () => choose(m));
            }
            resultsBox.appendChild(row);
        });
        resultsBox.style.display = members.length ? 'block' : 'none';
    }

    function choose(m) {
        recipientId.value = m.id;
        chosenName.textContent = m.name;
        chosenMeta.textContent = (m.ref_code || '') + ' · ' + (m.email || '');
        chosenBox.style.display = 'block';
        resultsBox.style.display = 'none';
        searchInput.value = '';
        searchInput.style.display = 'none';
    }

    clearBtn.addEventListener('click', () => {
        recipientId.value = '';
        chosenBox.style.display = 'none';
        searchInput.style.display = 'block';
        searchInput.focus();
    });

    searchInput.addEventListener('input', function () {
        const q = this.value.trim();
        clearTimeout(timer);
        if (q.length < 2) { resultsBox.style.display = 'none'; return; }
        timer = setTimeout(() => {
            fetch('<?= site_url('usercreditnotes/search-team') ?>?q=' + encodeURIComponent(q), {
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin'
            })
            .then(r => r.json())
            .then(res => {
                if (res.status === 'success' && res.members) {
                    renderResults(res.members);
                } else {
                    resultsBox.innerHTML = '<div class="ucn-result text-muted">' + (res.message || 'No results.') + '</div>';
                    resultsBox.style.display = 'block';
                }
            })
            .catch(() => { resultsBox.style.display = 'none'; });
        }, 250);
    });

    document.addEventListener('click', function (e) {
        if (!resultsBox.contains(e.target) && e.target !== searchInput) {
            resultsBox.style.display = 'none';
        }
    });

    form.addEventListener('submit', function (e) {
        if (!recipientId.value) {
            e.preventDefault();
            alert('Please select a team member.');
            return;
        }
        const val = parseFloat(valueInput.value || '0');
        if (!(val > 0)) {
            e.preventDefault();
            alert('Enter an amount greater than zero.');
            return;
        }
        if (val > AVAILABLE) {
            e.preventDefault();
            alert('Amount exceeds your available balance of ₹' + AVAILABLE.toFixed(2) + '.');
        }
    });
})();
</script>
</body>
</html>
