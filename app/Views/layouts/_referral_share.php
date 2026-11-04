<?php
/**
 * Referral QR & Share sheet.
 *
 * Turns the user's referral-code buttons (topbar + sidebar) into a share sheet:
 * a QR code plus one-tap share via WhatsApp / Telegram / Facebook / X / Email /
 * SMS / native share, and copy + QR download. On by default for everyone;
 * hidden when an admin switches `referral_share_enabled` off (then the plain
 * copy-link behaviour in footer.php remains).
 *
 * Included once per page from layouts/topbar.php. The QR library is self-hosted
 * — no external calls at runtime.
 */
helper('referral');
if (! (function_exists('referral_share_enabled') ? referral_share_enabled() : true)) {
    return; // admin switched it off — leave the plain copy button in place
}
?>
<script src="<?= base_url('assets/libs/qrcodejs/qrcode.min.js') ?>"></script>
<style>
  #refShareOverlay{position:fixed;inset:0;background:rgba(15,23,42,.5);backdrop-filter:blur(3px);-webkit-backdrop-filter:blur(3px);z-index:10600;display:none;align-items:center;justify-content:center;padding:16px;}
  #refShareOverlay *{box-sizing:border-box;}
  #refShareOverlay .rs-card{background:#fff;border-radius:22px;max-width:372px;width:100%;box-shadow:0 24px 70px rgba(15,23,42,.30);overflow:hidden;animation:rsIn .2s cubic-bezier(.2,.8,.2,1);}
  @keyframes rsIn{from{opacity:0;transform:translateY(10px) scale(.985)}to{opacity:1;transform:none}}
  #refShareOverlay .rs-head{display:flex;align-items:center;justify-content:space-between;padding:15px 16px 14px;border-bottom:1px solid #f1f3f7;}
  #refShareOverlay .rs-title{display:flex;align-items:center;gap:10px;font-size:.94rem;font-weight:700;color:#1e293b;letter-spacing:-.01em;}
  #refShareOverlay .rs-hico{width:30px;height:30px;border-radius:9px;background:#eef0fe;color:#333333;display:flex;align-items:center;justify-content:center;flex:0 0 auto;}
  #refShareOverlay .rs-x{width:30px;height:30px;border-radius:50%;border:none;background:#f1f5f9;color:#64748b;font-size:1.2rem;line-height:1;cursor:pointer;display:flex;align-items:center;justify-content:center;transition:background .15s,color .15s;flex:0 0 auto;}
  #refShareOverlay .rs-x:hover{background:#e2e8f0;color:#0f172a;}
  /* round close button with the cross drawn exactly in its centre (a text "x" never sits centred) */
  #refShareOverlay .rs-x{position:relative;width:36px!important;height:36px!important;min-width:36px;flex:0 0 36px;padding:0!important;border:1px solid #e2e8f0!important;font-size:0!important;line-height:0!important;}
  #refShareOverlay .rs-x::before,#refShareOverlay .rs-x::after{content:'';position:absolute;left:50%;top:50%;width:14px;height:2px;margin:-1px 0 0 -7px;border-radius:2px;background:currentColor;pointer-events:none;}
  #refShareOverlay .rs-x::before{transform:rotate(45deg);}
  #refShareOverlay .rs-x::after{transform:rotate(-45deg);}
  #refShareOverlay .rs-body{padding:22px 22px 18px;}
  #refQr{width:188px;height:188px;margin:0 auto;padding:14px;background:#fff;border:1px solid #eef1f6;border-radius:18px;box-shadow:0 6px 20px rgba(15,23,42,.07);display:flex;align-items:center;justify-content:center;}
  #refQr img,#refQr canvas{display:block;}
  .rs-cap{text-align:center;font-size:.75rem;color:#94a3b8;margin:13px 0 16px;}
  .rs-url{display:flex;align-items:center;gap:6px;background:#f6f8fb;border:1px solid #e7ebf1;border-radius:12px;padding:5px 5px 5px 14px;}
  .rs-url input{flex:1;min-width:0;border:none;background:transparent;font-size:.82rem;color:#334155;outline:none;text-overflow:ellipsis;}
  .rs-copy{display:inline-flex;align-items:center;gap:6px;border:none;background:#333333;color:#fff;font-size:.78rem;font-weight:600;padding:8px 14px;border-radius:9px;cursor:pointer;transition:background .15s;flex:0 0 auto;}
  .rs-copy:hover{background:#d94a2b;}
  .rs-copy.done{background:#43a88f;}
  .rs-divlabel{font-size:.66rem;letter-spacing:.12em;text-transform:uppercase;color:#a2adba;font-weight:700;text-align:center;margin:20px 0 12px;position:relative;}
  .rs-divlabel::before,.rs-divlabel::after{content:"";position:absolute;top:50%;width:26%;height:1px;background:#eef1f6;}
  .rs-divlabel::before{left:6%;} .rs-divlabel::after{right:6%;}
  .rs-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:4px;}
  .rs-btn{display:flex;flex-direction:column;align-items:center;gap:7px;padding:9px 2px;border-radius:14px;text-decoration:none;color:#556274;font-size:.69rem;font-weight:600;border:none;background:transparent;cursor:pointer;transition:background .14s;}
  .rs-btn:hover{background:#f5f7fb;color:#334155;}
  .rs-ico{width:46px;height:46px;border-radius:15px;display:flex;align-items:center;justify-content:center;color:#fff;box-shadow:0 5px 14px rgba(15,23,42,.14);}
  .rs-wa{background:#25d366;} .rs-tg{background:#229ed2;} .rs-fb{background:#1877f2;} .rs-tw{background:#0f172a;} .rs-em{background:#ea4335;} .rs-sm{background:#555555;} .rs-dl{background:#64748b;} .rs-mo{background:#333333;}
</style>

<div id="refShareOverlay" aria-hidden="true">
  <div class="rs-card" role="dialog" aria-modal="true" aria-label="Share referral link">
    <div class="rs-head">
      <span class="rs-title">
        <span class="rs-hico"><svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><line x1="8.59" y1="13.51" x2="15.42" y2="17.49"/><line x1="15.41" y1="6.51" x2="8.59" y2="10.49"/></svg></span>
        Share referral link
      </span>
      <button class="rs-x" onclick="refShareClose()" aria-label="Close">&times;</button>
    </div>
    <div class="rs-body">
      <div id="refQr"></div>
      <div class="rs-cap">Scan the code to open your referral link</div>
      <div class="rs-url">
        <input id="refShareUrl" type="text" readonly onclick="this.select()">
        <button class="rs-copy" id="rsCopyBtn" onclick="refShareCopy()"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg> Copy</button>
      </div>
      <div class="rs-divlabel">Share via</div>
      <div class="rs-grid">
        <a class="rs-btn" id="rsWa" target="_blank" rel="noopener"><span class="rs-ico rs-wa"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.876 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.263.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347M12.05 21.785h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.82 11.82 0 0 0-3.48-8.413"/></svg></span>WhatsApp</a>
        <a class="rs-btn" id="rsTg" target="_blank" rel="noopener"><span class="rs-ico rs-tg"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M11.944 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0a12 12 0 0 0-.056 0zm4.962 7.224c.1-.002.321.023.465.14a.506.506 0 0 1 .171.325c.016.093.036.306.02.472-.18 1.898-.962 6.502-1.36 8.627-.168.9-.499 1.201-.82 1.23-.696.065-1.225-.46-1.9-.902-1.056-.693-1.653-1.124-2.678-1.8-1.185-.78-.417-1.21.258-1.91.177-.184 3.247-2.977 3.307-3.23.007-.032.014-.15-.056-.212s-.174-.041-.249-.024c-.106.024-1.793 1.14-5.061 3.345-.48.33-.913.49-1.302.48-.428-.008-1.252-.241-1.865-.44-.752-.245-1.349-.374-1.297-.789.027-.216.325-.437.893-.663 3.498-1.524 5.83-2.529 6.998-3.014 3.332-1.386 4.025-1.627 4.476-1.635z"/></svg></span>Telegram</a>
        <a class="rs-btn" id="rsFb" target="_blank" rel="noopener"><span class="rs-ico rs-fb"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M9.101 23.691v-7.98H6.627v-3.667h2.474v-1.58c0-4.085 1.848-5.978 5.858-5.978.401 0 .955.042 1.468.103a8.68 8.68 0 0 1 1.141.195v3.325a8.623 8.623 0 0 0-.653-.036 26.805 26.805 0 0 0-.733-.009c-.707 0-1.259.096-1.675.309a1.686 1.686 0 0 0-.679.622c-.258.42-.374.995-.374 1.752v1.297h3.919l-.386 2.103-.287 1.564h-3.246v8.245C19.396 23.238 24 18.179 24 12.044c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.628 3.874 10.35 9.101 11.647z"/></svg></span>Facebook</a>
        <a class="rs-btn" id="rsX"  target="_blank" rel="noopener"><span class="rs-ico rs-tw"><svg viewBox="0 0 24 24" width="17" height="17" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></span>X</a>
        <a class="rs-btn" id="rsEmail"><span class="rs-ico rs-em"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 6-10 7L2 6"/></svg></span>Email</a>
        <a class="rs-btn" id="rsSms"><span class="rs-ico rs-sm"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8z"/></svg></span>SMS</a>
        <button type="button" class="rs-btn" onclick="refShareDownload()"><span class="rs-ico rs-dl"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg></span>Save QR</button>
        <button type="button" class="rs-btn" onclick="refShareNative()"><span class="rs-ico rs-mo"><svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><circle cx="5" cy="12" r="1.7"/><circle cx="12" cy="12" r="1.7"/><circle cx="19" cy="12" r="1.7"/></svg></span>More</button>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  window.__refShareEnabled = true;               // tells footer.php's copy handler to stand down
  var MSG = 'Join me on ANGC Infra — register with my referral link: ';
  var current = '';

  function set(id, href){ var e = document.getElementById(id); if (e) e.href = href; }

  function build(url){
    current = url;
    document.getElementById('refShareUrl').value = url;
    var u = encodeURIComponent(url), t = encodeURIComponent(MSG + url);
    set('rsWa', 'https://wa.me/?text=' + t);
    set('rsTg', 'https://t.me/share/url?url=' + u + '&text=' + encodeURIComponent(MSG));
    set('rsFb', 'https://www.facebook.com/sharer/sharer.php?u=' + u);
    set('rsX',  'https://twitter.com/intent/tweet?text=' + t);
    set('rsEmail', 'mailto:?subject=' + encodeURIComponent('Join me on ANGC Infra') + '&body=' + t);
    set('rsSms',   'sms:?&body=' + t);
    var box = document.getElementById('refQr'); box.innerHTML = '';
    try { new QRCode(box, { text: url, width: 160, height: 160, correctLevel: QRCode.CorrectLevel.M }); } catch (e) {}
  }

  window.refShareOpen  = function (url) { if (!url) return; build(url); var o = document.getElementById('refShareOverlay'); o.style.display = 'flex'; o.setAttribute('aria-hidden','false'); };
  window.refShareClose = function () { var o = document.getElementById('refShareOverlay'); o.style.display = 'none'; o.setAttribute('aria-hidden','true'); };
  window.refShareCopy  = function () {
    var v = document.getElementById('refShareUrl').value;
    if (navigator.clipboard && window.isSecureContext) { navigator.clipboard.writeText(v); }
    else { var i = document.getElementById('refShareUrl'); i.select(); try { document.execCommand('copy'); } catch (e) {} }
    var btn = document.getElementById('rsCopyBtn');
    if (btn) { var o = btn.innerHTML; btn.classList.add('done'); btn.innerHTML = '✓ Copied'; setTimeout(function(){ btn.classList.remove('done'); btn.innerHTML = o; }, 1600); }
  };
  window.refShareNative = function () {
    if (navigator.share) { navigator.share({ title: 'ANGC Infra referral', text: MSG, url: current }).catch(function(){}); }
    else { refShareCopy(); }
  };
  window.refShareDownload = function () {
    var el = document.querySelector('#refQr canvas') || document.querySelector('#refQr img');
    if (!el) return;
    var data = (el.tagName === 'CANVAS') ? el.toDataURL('image/png') : el.src;
    var a = document.createElement('a'); a.href = data; a.download = 'referral-qr.png';
    document.body.appendChild(a); a.click(); a.remove();
  };

  document.addEventListener('DOMContentLoaded', function () {
    var ov = document.getElementById('refShareOverlay');
    if (ov) ov.addEventListener('click', function (e) { if (e.target === ov) refShareClose(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') refShareClose(); });
    // one page-wide listener, so code buttons swapped in by the topbar's live refresh still open the sheet
    document.addEventListener('click', function (e) {
      var b = e.target.closest && e.target.closest('#copyBrButton,#copyInButton,#copyBr2Button,#copyIn2Button,#copyBr3Button');
      if (!b) return;
      e.preventDefault(); e.stopImmediatePropagation(); window.refShareOpen(b.dataset.id);
    }, true);
  });
})();
</script>
