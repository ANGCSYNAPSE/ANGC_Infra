<?php
/**
 * Payment congratulations dialog (member dashboard).
 * Opens when the live `payment_verified` notification arrives, and again after a
 * refresh or new visit until the member closes it (queued behind any other
 * celebration, one at a time).
 *
 * "View payment" marks the notification read (existing notifications/markRead
 * endpoint) and opens the payment. Closing only remembers this notification in
 * the browser, so no CSRF token is consumed while the member stays on the page.
 */
$pc = is_array($paymentCelebration ?? null) ? $paymentCelebration : [
    'id'      => 0,
    'eyebrow' => 'Congratulations!',
    'heading' => 'Your payment is verified',
    'body'    => 'Your payment has been verified by our accounts team.',
    'note'    => '',
    'sale'    => '',
    'link'    => '#',
];

// Scalloped badge outline: points on a circle joined by small outward arcs.
$bumps = 14; $cx = 60; $cy = 60; $r = 44;
$arc   = round($r * sin(M_PI / $bumps) * 1.08, 2);
$badge = '';
for ($i = 0; $i <= $bumps; $i++) {
    $a = 2 * M_PI * $i / $bumps - M_PI / 2;
    $x = round($cx + $r * cos($a), 2);
    $y = round($cy + $r * sin($a), 2);
    $badge .= $i === 0 ? "M{$x} {$y}" : " A{$arc} {$arc} 0 0 1 {$x} {$y}";
}
$badge .= ' Z';
$spark = 'M12 0 C12.9 7.6 16.4 11.1 24 12 C16.4 12.9 12.9 16.4 12 24 C11.1 16.4 7.6 12.9 0 12 C7.6 11.1 11.1 7.6 12 0 Z';
?>
<style>
    .pc-overlay {
        position: fixed; inset: 0; z-index: 2147483000; display: none;
        align-items: center; justify-content: center; padding: 16px;
        background: rgba(17, 12, 28, .42);
        -webkit-backdrop-filter: blur(14px) saturate(160%);
        backdrop-filter: blur(14px) saturate(160%);
    }
    .pc-overlay.is-open { display: flex; animation: pc-fade .35s ease-out both; }
    .pc-card {
        position: relative; overflow: hidden; width: 100%; max-width: 420px;
        padding: 34px 28px 28px; border-radius: 26px; text-align: center; color: #ece9f1;
        background: linear-gradient(165deg, rgba(52, 64, 84, .97) 0%, rgba(34, 43, 58, .98) 100%);
        border: 1px solid rgba(255, 255, 255, .10);
        box-shadow: 0 30px 80px rgba(10, 6, 20, .55), inset 0 1px 0 rgba(255, 255, 255, .08);
        animation: pc-pop .6s cubic-bezier(.2, 1.4, .4, 1) both;
    }
    /* Glass "mirror" sheen across the card */
    .pc-card::before {
        content: ""; position: absolute; inset: -40% -60% auto auto; width: 120%; height: 70%;
        background: linear-gradient(115deg, rgba(255,255,255,0) 30%, rgba(255,255,255,.07) 50%, rgba(255,255,255,0) 70%);
        transform: rotate(8deg); pointer-events: none; animation: pc-sheen 2.4s .5s ease-in-out both;
    }
    .pc-close {
        position: absolute; top: 12px; right: 12px; width: 34px; height: 34px; border: 0; border-radius: 50%;
        background: rgba(255, 255, 255, .06); color: #b9b3c4; padding: 0; cursor: pointer;
        font-size: 0; line-height: 0; /* the cross is drawn below, so it is centred exactly */
        transition: background .15s, color .15s;
    }
    .pc-close::before, .pc-close::after {
        content: ""; position: absolute; left: 50%; top: 50%; width: 14px; height: 2px; margin: -1px 0 0 -7px;
        border-radius: 2px; background: currentColor;
    }
    .pc-close::before { transform: rotate(45deg); }
    .pc-close::after { transform: rotate(-45deg); }
    .pc-close:hover, .pc-close:focus-visible { background: rgba(255, 255, 255, .14); color: #fff; outline: none; }
    .pc-art { position: relative; width: 220px; height: 190px; margin: 0 auto 14px; }
    .pc-badge { position: absolute; left: 50%; top: 50%; width: 172px; height: 172px; margin: -86px 0 0 -86px;
        animation: pc-badge .75s .1s cubic-bezier(.2, 1.5, .4, 1) both; }
    .pc-badge .pc-check { stroke-dasharray: 80; stroke-dashoffset: 80; animation: pc-draw .45s .6s ease-out forwards; }
    .pc-badge .pc-check-shadow { stroke-dasharray: 80; stroke-dashoffset: 80; animation: pc-draw .45s .55s ease-out forwards; }
    .pc-spark { position: absolute; fill: #fbf3dd; filter: drop-shadow(0 0 4px rgba(197, 165, 104, .7));
        animation: pc-twinkle 2.2s ease-in-out infinite; }
    .pc-spark.s1 { width: 22px; top: 6px; right: 22px; animation-delay: .9s; }
    .pc-spark.s2 { width: 18px; top: 72px; left: 4px; animation-delay: 1.3s; }
    .pc-spark.s3 { width: 26px; bottom: 6px; right: 12px; animation-delay: 1.1s; }
    .pc-confetti { position: absolute; left: 50%; top: 50%; width: 7px; height: 7px; border-radius: 2px; opacity: 0;
        animation: pc-burst .9s .55s cubic-bezier(.15, .7, .3, 1) forwards; }
    .pc-eyebrow { margin: 0 0 6px; color: #ecc872; font-size: 1.02rem; font-weight: 500; letter-spacing: .01em; }
    .pc-title { margin: 0 0 12px; color: #f4f2f7; font-size: 1.85rem; font-weight: 700; line-height: 1.2; }
    .pc-body { margin: 0 auto 6px; max-width: 340px; color: #b7b0c2; font-size: .98rem; line-height: 1.55; }
    .pc-sale { display: inline-block; margin: 6px 0 2px; padding: 3px 10px; border-radius: 999px;
        background: rgba(197, 165, 104, .22); color: #ecc872; font-size: .78rem; letter-spacing: .03em; }
    .pc-btn {
        display: inline-flex; align-items: center; justify-content: center; gap: 8px; margin-top: 20px;
        padding: 11px 24px; border: 1px solid rgba(255, 255, 255, .10); border-radius: 999px;
        background: rgba(255, 255, 255, .07); color: #f4f2f7; font-weight: 600; font-size: .98rem;
        cursor: pointer; text-decoration: none; transition: background .15s, transform .15s;
    }
    .pc-btn:hover, .pc-btn:focus-visible { background: rgba(255, 255, 255, .15); color: #fff; transform: translateY(-1px); outline: none; }
    .pc-btn[aria-busy="true"] { opacity: .7; pointer-events: none; }
    body.pc-lock { overflow: hidden; }

    @keyframes pc-fade { from { opacity: 0; } to { opacity: 1; } }
    @keyframes pc-pop { from { opacity: 0; transform: translateY(24px) scale(.88); } to { opacity: 1; transform: none; } }
    @keyframes pc-badge { from { opacity: 0; transform: scale(.3) rotate(-35deg); } to { opacity: 1; transform: none; } }
    @keyframes pc-draw { to { stroke-dashoffset: 0; } }
    @keyframes pc-twinkle { 0%, 100% { opacity: .35; transform: scale(.7) rotate(0deg); } 50% { opacity: 1; transform: scale(1.1) rotate(20deg); } }
    @keyframes pc-sheen { from { transform: translateX(-60%) rotate(8deg); opacity: 0; } 40% { opacity: 1; } to { transform: translateX(40%) rotate(8deg); opacity: 0; } }
    @keyframes pc-burst {
        0% { opacity: 1; transform: translate(-50%, -50%) rotate(0) scale(.6); }
        100% { opacity: 0; transform: translate(calc(-50% + var(--dx)), calc(-50% + var(--dy))) rotate(var(--rot)) scale(1); }
    }
    @media (max-width: 420px) { .pc-title { font-size: 1.5rem; } .pc-card { padding: 30px 20px 24px; } }
    @media (prefers-reduced-motion: reduce) {
        .pc-overlay.is-open, .pc-card, .pc-card::before, .pc-badge, .pc-spark, .pc-confetti { animation: none !important; }
        .pc-badge .pc-check, .pc-badge .pc-check-shadow { animation: none !important; stroke-dashoffset: 0; }
        .pc-confetti { display: none; }
    }
</style>

<div class="pc-overlay" id="pcOverlay" role="dialog" aria-modal="true" aria-labelledby="pcTitle" aria-describedby="pcBody"
     data-id="<?= (int) $pc['id'] ?>" data-link="<?= esc($pc['link'], 'attr') ?>">
    <div class="pc-card">
        <button type="button" class="pc-close" id="pcClose" aria-label="Close">&times;</button>

        <div class="pc-art" aria-hidden="true">
            <?php
            $colors = ['#34d399', '#e2b84d', '#a78bfa', '#f472b6', '#60a5fa', '#6fd3a6'];
            for ($i = 0; $i < 14; $i++):
                $ang = 2 * M_PI * $i / 14;
                $dist = 78 + ($i % 3) * 14;
            ?>
                <span class="pc-confetti" style="background:<?= $colors[$i % count($colors)] ?>;--dx:<?= round(cos($ang) * $dist) ?>px;--dy:<?= round(sin($ang) * $dist) ?>px;--rot:<?= ($i % 2 ? 1 : -1) * (120 + $i * 17) ?>deg;"></span>
            <?php endfor; ?>
            <svg class="pc-badge" viewBox="0 0 120 120">
                <path d="<?= $badge ?>" fill="#0b7a5c" transform="translate(-3 4)"/>
                <path d="<?= $badge ?>" fill="#10a37f"/>
                <polyline class="pc-check-shadow" points="38,63 53,78 85,43" fill="none" stroke="#9aa6a1" stroke-width="12" stroke-linecap="square" stroke-linejoin="miter" transform="translate(-3 3)"/>
                <polyline class="pc-check" points="38,63 53,78 85,43" fill="none" stroke="#ffffff" stroke-width="12" stroke-linecap="square" stroke-linejoin="miter"/>
            </svg>
            <svg class="pc-spark s1" viewBox="0 0 24 24"><path d="<?= $spark ?>"/></svg>
            <svg class="pc-spark s2" viewBox="0 0 24 24"><path d="<?= $spark ?>"/></svg>
            <svg class="pc-spark s3" viewBox="0 0 24 24"><path d="<?= $spark ?>"/></svg>
        </div>

        <p class="pc-eyebrow"><?= esc($pc['eyebrow']) ?></p>
        <h2 class="pc-title" id="pcTitle"><?= esc($pc['heading']) ?></h2>
        <p class="pc-body" id="pcBody"><?= esc($pc['body'] !== '' ? $pc['body'] : $pc['note']) ?></p>
        <span class="pc-sale" id="pcSale"<?= $pc['sale'] === '' ? ' hidden' : '' ?>><?= esc($pc['sale']) ?></span>
        <div>
            <a href="<?= esc($pc['link'], 'attr') ?>" class="pc-btn" id="pcView">View payment</a>
        </div>
    </div>
</div>

<script>
(function () {
    var overlay = document.getElementById('pcOverlay');
    if (!overlay) return;
    // The shared topbar sits inside #wrapper. Move the dialog to <body> (as the rank
    // dialog does) so no page container's stacking/overflow rule can hide it.
    if (overlay.parentNode !== document.body) document.body.appendChild(overlay);
    var KEY = 'gsipl.paymentCelebration.dismissed';
    var id = overlay.getAttribute('data-id');
    var link = overlay.getAttribute('data-link');
    var view = document.getElementById('pcView');
    var eyebrow = overlay.querySelector('.pc-eyebrow');
    var title = document.getElementById('pcTitle');
    var body = document.getElementById('pcBody');
    var sale = document.getElementById('pcSale');
    var lastFocus = null;

    // Closed ids are kept as a list, so several verified payments each stay hidden once closed.
    function dismissedList() { try { return JSON.parse(window.localStorage.getItem(KEY + '.list') || '[]') || []; } catch (e) { return []; } }
    function isDismissed(v) { return dismissedList().indexOf(String(v)) !== -1 || (function () { try { return window.localStorage.getItem(KEY) === String(v); } catch (e) { return false; } })(); }
    function remember() {
        try {
            var l = dismissedList();
            if (l.indexOf(String(id)) === -1) l.push(String(id));
            window.localStorage.setItem(KEY + '.list', JSON.stringify(l.slice(-50)));
            window.localStorage.setItem(KEY, id);
        } catch (e) { /* storage blocked: it shows again next visit */ }
    }

    function open() {
        lastFocus = document.activeElement;
        overlay.classList.add('is-open');
        document.body.classList.add('pc-lock');
        document.addEventListener('keydown', onKey);
        setTimeout(function () { view.focus({ preventScroll: true }); }, 50);
    }
    function close() {
        remember();
        overlay.classList.remove('is-open');
        document.body.classList.remove('pc-lock');
        document.removeEventListener('keydown', onKey);
        if (lastFocus && lastFocus.focus) lastFocus.focus();
        // Let the next waiting celebration (e.g. rank upgrade) open by itself.
        if (window.gsiplCelebrations) window.gsiplCelebrations.done();
    }
    function onKey(e) {
        if (e.key === 'Escape') { close(); return; }
        if (e.key === 'Tab') {   // keep focus inside the dialog
            var items = overlay.querySelectorAll('button, a[href]');
            var first = items[0], last = items[items.length - 1];
            if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
            else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
        }
    }

    document.getElementById('pcClose').addEventListener('click', close);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
    // Mark the notification read (same endpoint as the bell), then open the payment.
    // Navigating away right after means no form on this page keeps a stale CSRF token.
    view.addEventListener('click', function (e) {
        e.preventDefault();
        remember();
        view.setAttribute('aria-busy', 'true');
        var go = function () { window.location.href = link; };
        var fallback = setTimeout(go, 2500);
        var fd = new FormData();
        fd.append('<?= csrf_token() ?>', '<?= csrf_hash() ?>');
        fetch('<?= site_url('notifications/markRead') ?>/' + encodeURIComponent(id), {
            method: 'POST', body: fd, credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).catch(function () {}).then(function () { clearTimeout(fallback); go(); });
    });

    function saleFromTitle(notification) {
        var value = String(notification.title || '');
        return value.replace(/^payment\s+verified\s*[\u2013\u2014-]\s*/i, '').trim();
    }

    function showVerifiedPayment(notification) {
        if (!notification || notification.kind !== 'payment_verified') return;
        var nextId = String(notification.id || '');
        if (!nextId || nextId === '0' || isDismissed(nextId)) return;

        // Content is filled in when this celebration's turn comes, not when it
        // arrives, so one waiting behind another dialog never overwrites it.
        function start() {
            id = nextId;
            link = String(notification.link || '#');
            overlay.setAttribute('data-id', id);
            overlay.setAttribute('data-link', link);
            eyebrow.textContent = 'Congratulations!';
            title.textContent = 'Your payment is verified';
            body.textContent = String(notification.body || 'Your payment has been verified by our accounts team.');
            view.setAttribute('href', link);

            var saleId = saleFromTitle(notification);
            sale.textContent = saleId;
            sale.hidden = !saleId;
            open();
        }
        if (window.gsiplCelebrations) window.gsiplCelebrations.enqueue('pay:' + nextId, start);
        else if (!overlay.classList.contains('is-open')) start();
    }

    // The top bar emits this event from its server-sent-event connection (or
    // its fallback poll) so a new verification opens the dialog instantly.
    document.addEventListener('gsipl:live-update', function (event) {
        showVerifiedPayment(event.detail);
    });

    // A congratulations the member has not closed yet must come back after a refresh
    // or a new visit, on any page. The dashboard hands over the verified payment it
    // validated server-side; every other page checks the unread notifications.
    var firstId = overlay.getAttribute('data-id');
    if (firstId && firstId !== '0') {
        showVerifiedPayment({
            kind: 'payment_verified', id: firstId, link: link,
            title: 'Payment verified – ' + (sale.textContent || ''),
            body: body.textContent
        });
    } else {
        fetch('<?= site_url('notifications/feed') ?>?per_page=10', {
            credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' }
        }).then(function (r) { return r.ok ? r.json() : null; }).then(function (data) {
            if (!data || !data.success || !Array.isArray(data.feed)) return;
            var latest = data.feed.find(function (n) { return n.kind === 'payment_verified' && n.is_unread; });
            if (latest) showVerifiedPayment(latest);
        }).catch(function () {});
    }
})();
</script>
