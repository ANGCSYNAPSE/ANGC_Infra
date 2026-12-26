<?php
/**
 * Admin Notifications composer.
 * Variables expected:
 *   $recentSends  — array of recent notification_sends rows
 *   $groupCounts  — assoc: ['payments_due' => 47, 'all' => 312, …]
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Notifications | Nivara Grand Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?= view('layouts/_favicon') ?>
    <link href="<?= base_url('assets/css/icons.min.css')?>" rel="stylesheet" type="text/css" />
    <link href="<?= base_url('assets/css/app.min.css')?>" rel="stylesheet" type="text/css" id="app-default-stylesheet" />
    <script src="<?= base_url('assets/js/config.js?v=20261026');?>"></script>
    <style>
        :root {
            --ds-blue: #f45d3d; --ds-blue-soft: #fdeee9;
            --ds-green: #43a88f; --ds-green-soft: #e7f6f1;
            --ds-amber: #e2b84d; --ds-amber-soft: #fbf3dd;
            --ds-red: #dd5c7a;   --ds-red-soft: #fdecf0;
            --ds-text: #0f172a;  --ds-muted: #64748b;  --ds-border: #e2e8f0;
        }
        .nfx-panel { background:#fff; border:1px solid var(--ds-border); border-radius:12px; padding:22px; box-shadow:0 2px 10px rgba(0,0,0,.04); }
        .nfx-section-title { font-size:.85rem; font-weight:700; color:var(--ds-text); margin-bottom:14px; display:flex; align-items:center; gap:8px; }
        .nfx-section-title .nfx-icon { width:30px; height:30px; border-radius:8px; background:var(--ds-blue-soft); color:var(--ds-blue); display:inline-flex; align-items:center; justify-content:center; }
        .nfx-target-tile {
            border:1.5px solid var(--ds-border); border-radius:10px; padding:14px; cursor:pointer;
            transition:border-color .15s, background .15s, transform .15s;
        }
        .nfx-target-tile:hover { border-color:var(--ds-blue); background:#fafbff; transform:translateY(-1px); }
        .nfx-target-tile.is-active { border-color:var(--ds-blue); background:#eef4ff; box-shadow:0 0 0 3px rgba(244,93,61,.12); }
        .nfx-target-tile .nfx-target-title { font-size:.85rem; font-weight:700; color:var(--ds-text); }
        .nfx-target-tile .nfx-target-count { font-size:.7rem; color:var(--ds-muted); font-weight:600; margin-top:2px; }
        .nfx-sev-pill { display:inline-block; padding:4px 10px; border-radius:14px; font-size:.7rem; font-weight:700; cursor:pointer; border:1.5px solid transparent; }
        .nfx-sev-pill input { display:none; }
        .nfx-sev-info    { background:var(--ds-blue-soft);  color:#d94a2b; }
        .nfx-sev-success { background:var(--ds-green-soft); color:#1f7a64; }
        .nfx-sev-warning { background:var(--ds-amber-soft); color:#8a6414; }
        .nfx-sev-danger  { background:var(--ds-red-soft);   color:#b23a57; }
        .nfx-sev-pill.is-active { border-color:currentColor; }
        .nfx-send-btn { background:var(--ds-blue); color:#fff; border:none; padding:11px 24px; border-radius:8px; font-weight:700; font-size:.88rem; transition:opacity .15s; }
        .nfx-send-btn:hover { opacity:.9; }
        .nfx-send-btn:disabled { opacity:.5; cursor:not-allowed; }
        .nfx-preview-strip { background:#f8fafc; border-radius:8px; padding:10px 14px; font-size:.78rem; color:var(--ds-muted); }
        .nfx-preview-strip strong { color:var(--ds-text); }
    </style>
</head>
<body>
<div id="wrapper">
    <?= view('layouts/topbar'); ?>
    <div class="left-side-menu"><div class="h-100" data-simplebar><?= view('layouts/sidemenu'); ?><div class="clearfix"></div></div></div>

    <div class="content-page"><div class="content"><div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box pb-3 pt-4">
                    <h4 class="page-title fw-bold fs-3">Notifications</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="<?= site_url('dashboard') ?>">ANGC Infra</a></li>
                            <li class="breadcrumb-item active">Notifications</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- ╭───────────────── Composer (left, 8 cols) ───────────────╮ -->
            <div class="col-lg-8">
                <div class="nfx-panel">
                    <div class="nfx-section-title">
                        <span class="nfx-icon"><i data-feather="send" style="width:16px;height:16px;"></i></span>
                        Send Notification
                    </div>

                    <!-- Audience picker -->
                    <label class="form-label small fw-semibold text-uppercase text-muted" style="letter-spacing:.06em;font-size:.7rem;">Audience</label>
                    <div class="row g-2 mb-3" id="nfx-target-tiles">
                        <div class="col-md-3 col-6"><div class="nfx-target-tile" data-target-type="all" data-target-param="">
                            <div class="nfx-target-title">📢 All Users</div>
                            <div class="nfx-target-count"><?= $groupCounts['all'] ?? 0 ?> users</div>
                        </div></div>
                        <div class="col-md-3 col-6"><div class="nfx-target-tile" data-target-type="group" data-target-param="payments_due">
                            <div class="nfx-target-title">💸 Payments Due</div>
                            <div class="nfx-target-count"><?= $groupCounts['payments_due'] ?? 0 ?> users</div>
                        </div></div>
                        <div class="col-md-3 col-6"><div class="nfx-target-tile" data-target-type="group" data-target-param="verified">
                            <div class="nfx-target-title">✅ Verified Users</div>
                            <div class="nfx-target-count"><?= $groupCounts['verified'] ?? 0 ?> users</div>
                        </div></div>
                        <div class="col-md-3 col-6"><div class="nfx-target-tile" data-target-type="group" data-target-param="unverified">
                            <div class="nfx-target-title">🟡 Unverified</div>
                            <div class="nfx-target-count"><?= $groupCounts['unverified'] ?? 0 ?> users</div>
                        </div></div>
                        <div class="col-md-3 col-6"><div class="nfx-target-tile" data-target-type="group" data-target-param="brokers">
                            <div class="nfx-target-title">🤝 Brokers</div>
                            <div class="nfx-target-count"><?= $groupCounts['brokers'] ?? 0 ?> users</div>
                        </div></div>
                        <div class="col-md-9 col-6"><div class="nfx-target-tile" data-target-type="single" data-target-param="">
                            <div class="nfx-target-title">👤 Single User (search below)</div>
                            <div class="nfx-target-count">Pick one specific user by email or name</div>
                        </div></div>
                    </div>

                    <!-- Single-user picker (hidden unless 'single' selected) -->
                    <div id="nfx-single-picker" class="mb-3" style="display:none;">
                        <label class="form-label small fw-semibold text-uppercase text-muted" style="letter-spacing:.06em;font-size:.7rem;">User</label>
                        <input type="text" class="form-control" id="nfx-user-search"
                               placeholder="Type to search by name or email…">
                        <div id="nfx-user-suggestions" style="border:1px solid var(--ds-border);border-top:none;border-radius:0 0 8px 8px;background:#fff;max-height:220px;overflow-y:auto;display:none;"></div>
                        <input type="hidden" id="nfx-user-id" value="">
                    </div>

                    <!-- Preview strip -->
                    <div id="nfx-preview" class="nfx-preview-strip mb-3" style="display:none;">
                        Will be delivered to <strong id="nfx-preview-count">0</strong> users.
                        <span id="nfx-preview-sample" style="display:block;margin-top:4px;font-size:.7rem;"></span>
                    </div>

                    <!-- Severity -->
                    <label class="form-label small fw-semibold text-uppercase text-muted" style="letter-spacing:.06em;font-size:.7rem;">Severity</label>
                    <div class="mb-3 d-flex gap-2 flex-wrap">
                        <?php foreach (['info','success','warning','danger'] as $s): ?>
                        <label class="nfx-sev-pill nfx-sev-<?= $s ?> <?= $s === 'info' ? 'is-active' : '' ?>">
                            <input type="radio" name="nfx_severity" value="<?= $s ?>" <?= $s === 'info' ? 'checked' : '' ?>>
                            <?= ucfirst($s) ?>
                        </label>
                        <?php endforeach; ?>
                    </div>

                    <!-- Title -->
                    <label for="nfx-title" class="form-label small fw-semibold text-uppercase text-muted" style="letter-spacing:.06em;font-size:.7rem;">Title</label>
                    <input type="text" class="form-control mb-3" id="nfx-title" maxlength="160" placeholder="Short, clear, scannable">

                    <!-- Body -->
                    <label for="nfx-body" class="form-label small fw-semibold text-uppercase text-muted" style="letter-spacing:.06em;font-size:.7rem;">Message</label>
                    <textarea class="form-control mb-3" id="nfx-body" rows="5" maxlength="5000" placeholder="Full message body. Line breaks are preserved in both in-app and email."></textarea>

                    <!-- CTA Link -->
                    <label for="nfx-link" class="form-label small fw-semibold text-uppercase text-muted" style="letter-spacing:.06em;font-size:.7rem;">Optional CTA Link</label>
                    <input type="url" class="form-control mb-3" id="nfx-link" placeholder="https://… (renders as a button)">

                    <!-- Send email toggle -->
                    <div class="form-check mb-4">
                        <input class="form-check-input" type="checkbox" id="nfx-send-email" checked>
                        <label class="form-check-label" for="nfx-send-email">Also send via email</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="button" id="nfx-send-btn" class="nfx-send-btn">
                            <i data-feather="send" style="width:14px;height:14px;vertical-align:-2px;margin-right:6px;"></i>Send Notification
                        </button>
                        <span id="nfx-send-status" style="font-size:.8rem;color:var(--ds-muted);align-self:center;"></span>
                    </div>
                </div>
            </div>

            <!-- ╭───────────────── Recent sends (right, 4 cols) ──────────╮ -->
            <div class="col-lg-4">
                <div class="nfx-panel">
                    <div class="nfx-section-title">
                        <span class="nfx-icon" style="background:#f1f5f9;color:#475569;"><i data-feather="clock" style="width:16px;height:16px;"></i></span>
                        Recent Sends
                    </div>
                    <?php if (empty($recentSends)): ?>
                        <p class="text-muted small mb-0">No notifications sent yet.</p>
                    <?php else: ?>
                        <div style="max-height:560px;overflow-y:auto;">
                        <?php foreach ($recentSends as $s): ?>
                            <div style="border-bottom:1px solid var(--ds-border);padding:10px 0;">
                                <div style="font-weight:600;font-size:.82rem;color:var(--ds-text);"><?= esc($s['title']) ?></div>
                                <div style="font-size:.7rem;color:var(--ds-muted);margin-top:2px;">
                                    <?= esc(date('d M Y, h:i A', strtotime($s['created_at']))) ?>
                                    · Sent to <?= (int)$s['recipient_count'] ?>
                                    <?php if ($s['send_email']): ?> · ✉ <?= (int)$s['email_count'] ?><?php endif; ?>
                                </div>
                                <div style="font-size:.7rem;color:#94a3b8;margin-top:2px;">
                                    Target: <?= esc($s['target_type']) ?><?= !empty($s['target_param']) ? ' · ' . esc($s['target_param']) : '' ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

    </div></div>
    <?= view('layouts/adminfooter'); ?>
    </div>
</div>
<?= view('layouts/offcanvas'); ?>

<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
(function () {
    'use strict';

    // Materialise <i data-feather="…"> tags into inline SVG icons.
    if (window.feather && typeof window.feather.replace === 'function') {
        window.feather.replace();
    }

    var CSRF_NAME   = '<?= csrf_token() ?>';
    var CSRF_HASH   = '<?= csrf_hash() ?>';
    var SEND_URL    = '<?= site_url('admin/notifications/send') ?>';
    var PREVIEW_URL = '<?= site_url('admin/notifications/preview') ?>';
    var USER_SEARCH = '<?= site_url('users/searchActive') ?>';  // expects {q} GET → JSON list

    var $tiles     = document.querySelectorAll('.nfx-target-tile');
    var $singleBox = document.getElementById('nfx-single-picker');
    var $userSearch = document.getElementById('nfx-user-search');
    var $userId    = document.getElementById('nfx-user-id');
    var $sugg      = document.getElementById('nfx-user-suggestions');
    var $preview   = document.getElementById('nfx-preview');
    var $prevCount = document.getElementById('nfx-preview-count');
    var $prevSample= document.getElementById('nfx-preview-sample');
    var $sevPills  = document.querySelectorAll('.nfx-sev-pill');
    var $sendBtn   = document.getElementById('nfx-send-btn');
    var $sendStat  = document.getElementById('nfx-send-status');
    var $title     = document.getElementById('nfx-title');
    var $body      = document.getElementById('nfx-body');
    var $link      = document.getElementById('nfx-link');
    var $emailCb   = document.getElementById('nfx-send-email');

    var currentTarget = { type: null, param: null };

    function setActiveTile(tile) {
        $tiles.forEach(t => t.classList.remove('is-active'));
        tile.classList.add('is-active');
        currentTarget.type  = tile.getAttribute('data-target-type');
        currentTarget.param = tile.getAttribute('data-target-param');
        $singleBox.style.display = (currentTarget.type === 'single') ? '' : 'none';
        if (currentTarget.type !== 'single') $userId.value = '';
        refreshPreview();
    }
    $tiles.forEach(t => t.addEventListener('click', () => setActiveTile(t)));

    // Severity pill toggle
    $sevPills.forEach(p => {
        p.addEventListener('click', () => {
            $sevPills.forEach(x => x.classList.remove('is-active'));
            p.classList.add('is-active');
            p.querySelector('input').checked = true;
        });
    });

    function currentSeverity() {
        const cb = document.querySelector('input[name="nfx_severity"]:checked');
        return cb ? cb.value : 'info';
    }

    // ── User search (single-user target) ──────────────────────────────────
    var searchTimer = 0;
    $userSearch.addEventListener('input', function () {
        clearTimeout(searchTimer);
        const q = this.value.trim();
        if (q.length < 2) { $sugg.style.display = 'none'; return; }
        searchTimer = setTimeout(() => doUserSearch(q), 250);
    });
    function doUserSearch(q) {
        fetch(USER_SEARCH + '?q=' + encodeURIComponent(q), {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            credentials: 'same-origin',
        })
            .then(r => r.ok ? r.json() : Promise.reject(r.statusText))
            .then(data => {
                const rows = Array.isArray(data) ? data : (data.users || []);
                $sugg.innerHTML = rows.length === 0
                    ? '<div class="text-muted small p-2">No matches</div>'
                    : rows.map(u =>
                        '<div class="nfx-user-row" data-uid="' + u.id + '" data-label="' + escHtml((u.first_name + ' ' + (u.last_name||'')).trim()) + ' &lt;' + escHtml(u.email || '') + '&gt;" style="padding:8px 12px;cursor:pointer;border-bottom:1px solid #f1f5f9;">' +
                        '<div style="font-weight:600;font-size:.85rem;">' + escHtml((u.first_name + ' ' + (u.last_name||'')).trim()) + '</div>' +
                        '<div style="font-size:.75rem;color:#64748b;">' + escHtml(u.email || '') + '</div></div>'
                      ).join('');
                $sugg.style.display = '';
            })
            .catch(() => { $sugg.style.display = 'none'; });
    }
    $sugg.addEventListener('click', function (e) {
        const row = e.target.closest('.nfx-user-row');
        if (!row) return;
        $userId.value     = row.getAttribute('data-uid');
        $userSearch.value = row.getAttribute('data-label');
        $sugg.style.display = 'none';
        currentTarget.param = $userId.value;
        refreshPreview();
    });

    // ── Preview (target → count) ──────────────────────────────────────────
    function refreshPreview() {
        if (!currentTarget.type) { $preview.style.display = 'none'; return; }
        if (currentTarget.type === 'single' && !currentTarget.param) {
            $preview.style.display = 'none'; return;
        }
        const url = PREVIEW_URL +
            '?target_type=' + encodeURIComponent(currentTarget.type) +
            '&target_param=' + encodeURIComponent(currentTarget.param || '');
        fetch(url, {
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            credentials: 'same-origin',
        })
            .then(r => r.json())
            .then(d => {
                if (!d.success) { $preview.style.display = 'none'; return; }
                $prevCount.textContent = d.count;
                $prevSample.innerHTML  = d.sample && d.sample.length
                    ? 'e.g. ' + d.sample.slice(0, 3).map(s => escHtml(s)).join(', ') + (d.sample.length > 3 ? '…' : '')
                    : '';
                $preview.style.display = '';
            })
            .catch(() => { $preview.style.display = 'none'; });
    }

    function escHtml(s) { return String(s ?? '').replace(/[&<>"']/g, c => '&#' + c.charCodeAt(0) + ';'); }

    // ── Send ──────────────────────────────────────────────────────────────
    $sendBtn.addEventListener('click', function () {
        if (!currentTarget.type) { $sendStat.textContent = 'Pick an audience first.'; return; }
        if (currentTarget.type === 'single' && !$userId.value) { $sendStat.textContent = 'Pick a user.'; return; }
        if (!$title.value.trim()) { $sendStat.textContent = 'Title is required.'; $title.focus(); return; }
        if (!$body.value.trim())  { $sendStat.textContent = 'Message body is required.'; $body.focus(); return; }

        const fd = new FormData();
        fd.append('title',         $title.value.trim());
        fd.append('body',          $body.value.trim());
        fd.append('target_type',   currentTarget.type);
        fd.append('target_param',  currentTarget.type === 'single' ? $userId.value : (currentTarget.param || ''));
        fd.append('severity',      currentSeverity());
        fd.append('link',          $link.value.trim());
        fd.append('send_email',    $emailCb.checked ? '1' : '0');
        fd.append(CSRF_NAME,       CSRF_HASH);

        $sendBtn.disabled = true;
        $sendStat.textContent = 'Sending…';

        fetch(SEND_URL, {
            method: 'POST', body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
            credentials: 'same-origin',
        })
            .then(r => r.json())
            .then(d => {
                if (d && d.csrf_hash) CSRF_HASH = d.csrf_hash;
                if (d.success) {
                    $sendStat.style.color = 'var(--ds-green)';
                    $sendStat.textContent = '✓ Sent to ' + d.recipient_count + ' user' + (d.recipient_count === 1 ? '' : 's')
                        + (d.email_count ? ' (' + d.email_count + ' emails)' : '');
                    $title.value = ''; $body.value = ''; $link.value = '';
                    setTimeout(() => location.reload(), 1500);
                } else {
                    $sendStat.style.color = 'var(--ds-red)';
                    $sendStat.textContent = d.message || 'Send failed.';
                }
            })
            .catch(err => {
                $sendStat.style.color = 'var(--ds-red)';
                $sendStat.textContent = 'Network error: ' + err;
            })
            .finally(() => { $sendBtn.disabled = false; });
    });

})();
</script>
</body>
</html>