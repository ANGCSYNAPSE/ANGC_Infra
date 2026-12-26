<?php
/**
 * User notifications full-list page.
 * Variables expected:
 *   $feed — array of notification rows from NotificationModel::feedForUser
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <title>Notifications | Nivara Grand</title>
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
        .nfu-panel { background:#fff; border:1px solid var(--ds-border); border-radius:12px; box-shadow:0 2px 10px rgba(0,0,0,.04); overflow:hidden; }
        /* Desktop: icon | text | Open | dot + dismiss, with Open on the right,
           vertically centred. Phones: Open drops under the text (see below). */
        .nfu-row {
            display:grid; grid-template-columns:40px minmax(0,1fr) auto auto;
            grid-template-areas:"icon body cta side";
            column-gap:14px; align-items:center;
            padding:16px 20px; border-bottom:1px solid #f1f5f9;
            cursor:pointer; transition:background .12s;
        }
        .nfu-row > .nfu-icon { grid-area:icon; align-self:start; }
        .nfu-row > .nfu-body { grid-area:body; }
        .nfu-row > .nfu-cta  { grid-area:cta; }
        .nfu-side { grid-area:side; width:44px; display:flex; align-items:center; justify-content:flex-end; gap:6px; align-self:start; }
        .nfu-row:hover { background:#f8fafc; }
        .nfu-row:last-child { border-bottom:none; }
        .nfu-row.is-unread { background:linear-gradient(90deg, #fdeee9 0, #fff 60%); }
        .nfu-row.is-unread .nfu-title { color:var(--ds-blue); }
        .nfu-icon {
            width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center;
            font-size:1rem; flex-shrink:0;
        }
        .nfu-icon.is-info    { background:var(--ds-blue-soft);  color:var(--ds-blue); }
        .nfu-icon.is-success { background:var(--ds-green-soft); color:var(--ds-green); }
        .nfu-icon.is-warning { background:var(--ds-amber-soft); color:var(--ds-amber); }
        .nfu-icon.is-danger  { background:var(--ds-red-soft);   color:var(--ds-red); }
        .nfu-body  { min-width:0; }
        .nfu-title { font-weight:600; color:var(--ds-text); font-size:.92rem; margin-bottom:4px; }
        .nfu-text  { color:var(--ds-muted); font-size:.85rem; line-height:1.5; white-space:pre-wrap; }
        .nfu-meta  {
            display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-top:8px;
            font-size:.7rem; color:#94a3b8;
        }
        .nfu-project { display:inline-flex; align-items:center; font-weight:600; color:var(--ds-blue,#f45d3d); background:rgba(244,93,61,.10); border-radius:20px; padding:1px 9px; }
        .nfu-cta {
            display:inline-flex; align-items:center; justify-content:center; gap:4px;
            padding:4px 12px; min-width:64px; height:28px; background:var(--ds-blue); color:#fff; white-space:nowrap;
            border-radius:6px; font-size:.72rem; font-weight:600; line-height:1; text-decoration:none;
        }
        .nfu-cta:hover { color:#fff; filter:brightness(1.08); }
        .nfu-dot { width:8px; height:8px; border-radius:50%; background:var(--ds-blue); }
        @media (max-width: 575.98px) {
            /* Phone: icon | text | dismiss on the first line, Open full width under
               the text so it is an easy thumb target and never squeezes the text. */
            .nfu-row {
                grid-template-columns:36px minmax(0,1fr) auto;
                grid-template-areas:"icon body side" ". cta cta";
                column-gap:12px; row-gap:10px; padding:14px 14px;
            }
            .nfu-icon { width:36px; height:36px; }
            .nfu-row > .nfu-cta { justify-self:end; }
            .nfu-side { width:auto; }
        }
        .nfu-empty { padding:48px 20px; text-align:center; color:var(--ds-muted); }
        .nfu-dismiss{border:0;background:transparent;color:#94a3b8;padding:5px;align-self:flex-start}.nfu-dismiss:hover{color:var(--ds-red)}
    </style>
</head>
<body>
<div id="wrapper">
    <?= view('layouts/topbar'); ?>
    <div class="left-side-menu"><div class="h-100" data-simplebar><?= view('layouts/sidemenu'); ?><div class="clearfix"></div></div></div>

    <div class="content-page"><div class="content"><div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box pb-3 pt-4 d-flex justify-content-between align-items-center flex-wrap">
                    <h4 class="page-title fw-bold fs-3 mb-0">Notifications</h4>
                    <button type="button" id="nfu-mark-all" class="btn btn-sm" style="background:var(--ds-blue-soft);color:var(--ds-blue);border:none;font-weight:600;border-radius:8px;padding:6px 12px;font-size:.78rem;">
                        <i data-feather="check-circle" style="width:14px;height:14px;vertical-align:-2px;margin-right:4px;"></i>Mark all as read
                    </button>
                </div>
            </div>
        </div>

        <div class="nfu-panel" id="nfu-list">
            <?php if (empty($feed)): ?>
                <div class="nfu-empty">
                    <i data-feather="bell-off" style="width:36px;height:36px;color:#cbd5e1;margin-bottom:10px;"></i>
                    You don't have any notifications yet.
                </div>
            <?php else: ?>
                <?php
                // Icon, colours and label per notification kind (shared with the bell dropdown).
                helper('notification');
                foreach ($feed as $n):
                    [$icon, $fg, $bg, $kindLabel] = ntf_kind($n['kind'] ?? '');
                ?>
                <div class="nfu-row <?= $n['is_unread'] ? 'is-unread' : '' ?>" data-id="<?= (int)$n['id'] ?>" data-link="<?= esc($n['link'] ?? '') ?>">
                    <div class="nfu-icon is-<?= esc($n['severity']) ?>" style="background:<?= $bg ?>;color:<?= $fg ?>;" title="<?= esc($kindLabel) ?>"><i data-feather="<?= esc($icon) ?>" style="width:18px;height:18px;"></i></div>
                    <div class="nfu-body">
                        <div class="nfu-title"><?= esc($n['title']) ?></div>
                        <div class="nfu-text"><?= esc($n['body']) ?></div>
                        <div class="nfu-meta">
                            <span class="nfu-kind" style="color:<?= $fg ?>;font-weight:600;"><?= esc($kindLabel) ?></span>
                            <?php if (!empty($n['project_name'])): ?>
                                <?php /* Which project this notice concerns. Absent on
                                        company-wide notices (KYC, withdrawals, rank),
                                        where naming a project would be wrong. */ ?>
                                <span class="nfu-project"><?= esc($n['project_name']) ?></span>
                            <?php endif; ?>
                            <span><?= esc($n['time_ago']) ?></span>
                            <?php if ($n['is_unread']): ?>
                                <span class="nfu-unread-tag" style="color:var(--ds-blue);font-weight:600;">• Unread</span>
                            <?php endif; ?>
                        </div>
                    </div>
                    <?php if (!empty($n['link']) && ($n['kind'] ?? '') !== 'rank_upgraded'): ?>
                        <a href="<?= esc($n['link']) ?>" class="nfu-cta">Open &rsaquo;</a>
                    <?php endif; ?>
                    <div class="nfu-side">
                        <?php if ($n['is_unread']): ?><div class="nfu-dot"></div><?php endif; ?>
                        <button type="button" class="nfu-dismiss" data-dismiss-id="<?= (int)$n['id'] ?>" aria-label="Dismiss notification"><i data-feather="x" style="width:15px;height:15px;"></i></button>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        <?php if (($totalPages ?? 1) > 1): ?>
            <nav class="d-flex justify-content-between align-items-center mt-3" aria-label="Notifications pages">
                <span class="small text-muted">Page <?= (int) ($page ?? 1) ?> of <?= (int) $totalPages ?> · <?= (int) ($total ?? 0) ?> notifications</span>
                <div class="btn-group btn-group-sm">
                    <?php if (($page ?? 1) > 1): ?><a class="btn btn-outline-secondary" href="<?= site_url('notifications?page=' . ((int)$page - 1)) ?>">Previous</a><?php endif; ?>
                    <?php if (($page ?? 1) < $totalPages): ?><a class="btn btn-outline-secondary" href="<?= site_url('notifications?page=' . ((int)$page + 1)) ?>">Next</a><?php endif; ?>
                </div>
            </nav>
        <?php endif; ?>

    </div></div>
    <?= view('layouts/footer'); ?>
    </div>
</div>
<?= view('layouts/offcanvas'); ?>

<script src="<?= base_url('assets/js/vendor.min.js') ?>"></script>
<script src="<?= base_url('assets/js/app.js?v=20261026') ?>"></script>
<script>
(function () {
    'use strict';

    // Materialise all <i data-feather="…"> tags on the page into inline SVG.
    // Safe to call multiple times — feather only touches tags that still
    // have a data-feather attribute (replaced tags lose it).
    if (window.feather && typeof window.feather.replace === 'function') {
        window.feather.replace();
    }

    var CSRF_NAME = '<?= csrf_token() ?>';
    var CSRF_HASH = '<?= csrf_hash() ?>';
    var MARK_ONE  = '<?= site_url('notifications/markRead') ?>';
    var MARK_ALL  = '<?= site_url('notifications/markAllRead') ?>';
    var DELETE_ONE = '<?= site_url('notifications/delete') ?>';

    // Row click → mark read + follow link (if any)
    document.querySelectorAll('.nfu-row').forEach(function (row) {
        row.addEventListener('click', function (event) {
            if (event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
            event.preventDefault();
            const id   = row.getAttribute('data-id');
            const link = row.getAttribute('data-link');
            const fd = new FormData();
            fd.append(CSRF_NAME, CSRF_HASH);

            fetch(MARK_ONE + '/' + id, {
                method: 'POST', body: fd,
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                credentials: 'same-origin',
            })
                .then(r => r.json())
                .then(d => {
                    if (d && d.csrf_hash) CSRF_HASH = d.csrf_hash;
                    row.classList.remove('is-unread');
                    const dot = row.querySelector('.nfu-dot');
                    if (dot) dot.remove();
                    if (link) window.location.href = link;
                })
                .catch(() => { if (link) window.location.href = link; });
        });
    });

    // Mark-all-read: update rows and every unread counter at once, then confirm with
    // the server (and put things back if it fails).
    function setUnreadCount(n) {
        var text = n > 99 ? '99+' : String(n), show = n > 0 ? '' : 'none';
        ['ntf-bell-badge', 'ntf-menu-badge'].forEach(function (id) {
            var el = document.getElementById(id);
            if (el) { el.textContent = text; el.style.display = show; }
        });
        document.querySelectorAll('.nav-badge-ntf').forEach(function (el) { el.textContent = text; el.style.display = show; });
    }
    document.getElementById('nfu-mark-all').addEventListener('click', function () {
        var btn = this;
        var rows = Array.prototype.slice.call(document.querySelectorAll('.nfu-row.is-unread'));
        var badge = document.getElementById('ntf-bell-badge');
        var before = badge ? parseInt(badge.textContent, 10) || 0 : rows.length;
        rows.forEach(function (r) {
            r.classList.remove('is-unread');
            var dot = r.querySelector('.nfu-dot'); if (dot) dot.remove();
            var tag = r.querySelector('.nfu-unread-tag'); if (tag) tag.remove();
        });
        setUnreadCount(0);
        document.dispatchEvent(new CustomEvent('gsipl:all-notifications-read'));
        btn.disabled = true;
        var fd = new FormData();
        fd.append(CSRF_NAME, CSRF_HASH);
        fetch(MARK_ALL, {
            method: 'POST', body: fd,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            credentials: 'same-origin',
        })
            .then(r => r.json())
            .then(d => {
                if (d && d.csrf_hash) CSRF_HASH = d.csrf_hash;
                if (d && d.success === false) throw new Error('failed');
            })
            .catch(function () { window.location.reload(); })   // server said no: show the true state
            .finally(function () { btn.disabled = false; });
    });

    document.querySelectorAll('[data-dismiss-id]').forEach(function (button) {
        button.addEventListener('click', function (event) {
            event.stopPropagation();
            var row = button.closest('.nfu-row');
            var fd = new FormData(); fd.append(CSRF_NAME, CSRF_HASH);
            fetch(DELETE_ONE + '/' + button.getAttribute('data-dismiss-id'), {
                method: 'POST', body: fd, headers: {'X-Requested-With':'XMLHttpRequest'}, credentials:'same-origin'
            }).then(r => r.json()).then(d => {
                if (d && d.csrf_hash) CSRF_HASH = d.csrf_hash;
                if (d && d.success) row.remove();
            });
        });
    });
})();
</script>
</body>
</html>
