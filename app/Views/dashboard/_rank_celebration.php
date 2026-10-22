<style>
    .rc-overlay { position:fixed; inset:0; z-index:2147483000; display:none; align-items:center; justify-content:center; padding:16px; background:rgba(15,23,42,.48); backdrop-filter:blur(8px); }
    .rc-overlay.is-open { display:flex; animation:rc-fade .25s ease-out; }
    .rc-card { position:relative; width:100%; max-width:452px; overflow:hidden; border-radius:23px; background:#fff; box-shadow:0 28px 75px rgba(15,23,42,.35); text-align:center; }
    .rc-top { position:relative; height:165px; overflow:visible; color:#fff; background:linear-gradient(120deg,#344054 0%,#41557a 60%,#527BB8 100%); }
    .rc-top:after { content:''; position:absolute; width:132%; height:94px; left:-16%; bottom:-68px; border-radius:50% 50% 0 0; background:#fff; }
    .rc-medal { position:absolute; z-index:2; left:50%; bottom:-37px; width:120px; height:120px; transform:translateX(-50%); display:grid; place-items:center; isolation:isolate; filter:drop-shadow(0 8px 8px rgba(73,35,141,.25)); }
    .rc-medal:before { content:''; position:absolute; z-index:1; inset:0; background:#ecc872; clip-path:polygon(50% 0,61% 10%,75% 6%,82% 20%,96% 24%,91% 38%,100% 50%,91% 62%,96% 76%,82% 80%,75% 94%,61% 90%,50% 100%,39% 90%,25% 94%,18% 80%,4% 76%,9% 62%,0 50%,9% 38%,4% 24%,18% 20%,25% 6%,39% 10%); }
    .rc-medal:after { content:''; position:absolute; z-index:2; inset:22px; border:5px solid rgba(239,171,35,.75); border-radius:50%; background:#ecc872; }
    .rc-medal svg { position:relative; z-index:3; width:51px; height:51px; color:#fff; }
    .rc-ribbon { position:absolute; z-index:0; bottom:-29px; width:31px; height:69px; background:linear-gradient(135deg,#C5A568,#A8884D); clip-path:polygon(0 0,100% 0,77% 100%,50% 82%,24% 100%); }
    .rc-ribbon.left { left:20px; transform:rotate(23deg); } .rc-ribbon.right { right:20px; transform:rotate(-23deg); }
    .rc-confetti { position:absolute; z-index:1; width:8px; height:8px; border-radius:2px; background:#ecc872; transform:rotate(18deg); }
    .rc-confetti.c1 { top:32px; left:42px; width:5px; height:16px; background:#ecc872; transform:rotate(-34deg); }
    .rc-confetti.c2 { top:50px; right:48px; width:7px; height:7px; border-radius:50%; background:#ecc872; }
    .rc-confetti.c3 { top:83px; left:82px; width:9px; height:9px; background:#fff06d; transform:rotate(30deg); }
    .rc-confetti.c4 { top:72px; right:88px; width:6px; height:15px; background:#ecc872; transform:rotate(-25deg); }
    .rc-confetti.c5 { top:23px; right:118px; width:9px; height:9px; border:2px solid #fff; background:transparent; border-radius:50%; }
    .rc-spark { position:absolute; z-index:1; color:#fff6a7; font-size:31px; line-height:1; }
    .rc-spark.left { top:43px; left:17px; } .rc-spark.right { top:33px; right:17px; color:#ecc872; }
    .rc-close { position:absolute; z-index:4; right:14px; top:14px; width:34px; height:34px; border:0; border-radius:50%; background:rgba(255,255,255,.16); color:#fff; padding:0; font-size:0; line-height:0; cursor:pointer; }
    .rc-close::before, .rc-close::after { content:''; position:absolute; left:50%; top:50%; width:14px; height:2px; margin:-1px 0 0 -7px; border-radius:2px; background:currentColor; }
    .rc-close::before { transform:rotate(45deg); } .rc-close::after { transform:rotate(-45deg); }
    .rc-card-body { padding:75px 30px 28px; }
    .rc-eyebrow { margin:0 0 7px; color:#527BB8; font-size:.82rem; font-weight:800; text-transform:uppercase; letter-spacing:.08em; }
    .rc-title { margin:0; color:#172033; font-size:1.48rem; font-weight:800; }
    .rc-rank { display:inline-block; margin:14px 0 10px; padding:7px 16px; border-radius:999px; background:#EEF2F9; color:#344054; font-weight:800; font-size:.91rem; }
    .rc-body { margin:0; color:#64748b; line-height:1.52; font-size:.9rem; }
    body.rc-lock { overflow:hidden; }
    @keyframes rc-fade { from { opacity:0; } to { opacity:1; } }
</style>

<div class="rc-overlay" id="rcOverlay" role="dialog" aria-modal="true" aria-labelledby="rcTitle" aria-describedby="rcBody">
    <div class="rc-card">
        <button type="button" class="rc-close" id="rcClose" aria-label="Close">&times;</button>
        <div class="rc-top">
            <span class="rc-spark left" aria-hidden="true">✦</span><span class="rc-spark right" aria-hidden="true">✦</span>
            <span class="rc-confetti c1" aria-hidden="true"></span><span class="rc-confetti c2" aria-hidden="true"></span><span class="rc-confetti c3" aria-hidden="true"></span><span class="rc-confetti c4" aria-hidden="true"></span><span class="rc-confetti c5" aria-hidden="true"></span>
            <div class="rc-medal" aria-hidden="true">
                <span class="rc-ribbon left"></span><span class="rc-ribbon right"></span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="m12 4 1.85 3.74L18 8.34l-3 2.92.71 4.12L12 13.44l-3.71 1.94.71-4.12-3-2.92 4.15-.6L12 4Z" fill="currentColor" stroke="none"></path>
                </svg>
            </div>
        </div>
        <div class="rc-card-body">
            <p class="rc-eyebrow">Congratulations!</p>
            <h2 class="rc-title" id="rcTitle">Your rank has been upgraded</h2>
            <span class="rc-rank" id="rcRank" hidden></span>
            <p class="rc-body" id="rcBody">Your new rank is now active.</p>
        </div>
    </div>
</div>

<script>
(function () {
    var overlay = document.getElementById('rcOverlay');
    if (!overlay) return;
    // The shared topbar sits inside #wrapper. Move the modal to <body> so
    // no dashboard-specific stacking context or overflow rule can hide it.
    if (overlay.parentNode !== document.body) document.body.appendChild(overlay);
    // Versioned after moving the dialog out of the dashboard wrapper. This
    // lets an unread upgrade that was previously hidden by that wrapper show
    // once with the corrected overlay.
    var KEY = 'gsipl.rankCelebration.dismissed.v2';
    var id = '';
    var rank = document.getElementById('rcRank');
    var title = document.getElementById('rcTitle');
    var body = document.getElementById('rcBody');
    var closeButton = document.getElementById('rcClose');
    var lastFocus = null;

    // Closed ids are kept as a list, so every upgrade stays hidden once the member closed it.
    function list() { try { return JSON.parse(window.localStorage.getItem(KEY + '.list') || '[]') || []; } catch (e) { return []; } }
    function dismissed(v) {
        try { if (window.localStorage.getItem(KEY) === String(v)) return true; } catch (e) {}
        return list().indexOf(String(v)) !== -1;
    }
    function remember() {
        try {
            var l = list(); if (l.indexOf(String(id)) === -1) l.push(String(id));
            window.localStorage.setItem(KEY + '.list', JSON.stringify(l.slice(-50)));
            window.localStorage.setItem(KEY, id);
        } catch (e) {}
    }
    function close() {
        remember(); overlay.classList.remove('is-open'); document.body.classList.remove('rc-lock');
        document.removeEventListener('keydown', onKey);
        if (lastFocus && lastFocus.focus) lastFocus.focus();
        // Let the next waiting celebration (e.g. payment verified) open by itself.
        if (window.gsiplCelebrations) window.gsiplCelebrations.done();
    }
    function onKey(e) { if (e.key === 'Escape') close(); }
    function open() {
        lastFocus = document.activeElement; overlay.classList.add('is-open'); document.body.classList.add('rc-lock');
        document.addEventListener('keydown', onKey);
        setTimeout(function () { closeButton.focus({preventScroll:true}); }, 30);
    }
    function rankFromTitle(notification) {
        var label = String(notification.title || '');
        label = label.replace(/^rank\s+upgraded\s*[\u2013\u2014-]\s*/i, '');
        label = label.replace(/^congratulations\s*[\u2013\u2014-]\s*you\s+are\s+now\s*/i, '');
        return label.trim();
    }
    function showRankUpgrade(notification) {
        if (!notification || notification.kind !== 'rank_upgraded') return;
        var nextId = String(notification.id || '');
        if (!nextId || dismissed(nextId)) return;
        // Content is filled in when this celebration's turn comes, not when it
        // arrives, so one waiting behind another dialog never overwrites it.
        function start() {
            id = nextId;
            title.textContent = 'Your rank has been upgraded';
            body.textContent = String(notification.body || 'Your new rank is now active.');
            var rankName = rankFromTitle(notification);
            rank.textContent = rankName; rank.hidden = !rankName;
            open();
        }
        if (window.gsiplCelebrations) window.gsiplCelebrations.enqueue('rank:' + nextId, start);
        else if (!overlay.classList.contains('is-open')) start();
    }

    closeButton.addEventListener('click', close);
    overlay.addEventListener('click', function (e) { if (e.target === overlay) close(); });
    document.addEventListener('gsipl:live-update', function (event) { showRankUpgrade(event.detail); });

    // A rank can be changed while the member is on another page, offline, or
    // between page loads. The live event is instant when the page is open;
    // this small initial check also opens the celebration for the latest
    // unread rank upgrade after they arrive back in the portal. The dismissed
    // id keeps it from returning on later refreshes.
    fetch('<?= site_url('notifications/feed') ?>?per_page=10', {
        credentials: 'same-origin',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
    }).then(function (response) {
        return response.ok ? response.json() : null;
    }).then(function (data) {
        if (!data || !data.success || !Array.isArray(data.feed)) return;
        var latest = data.feed.find(function (notification) {
            return notification.kind === 'rank_upgraded' && notification.is_unread;
        });
        if (latest) showRankUpgrade(latest);
    }).catch(function () {});
})();
</script>
