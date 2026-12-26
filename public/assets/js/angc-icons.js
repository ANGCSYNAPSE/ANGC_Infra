/* ANGC Infra — swaps every Font Awesome / Unicons / Bootstrap Icons / MDI / Feather icon for the
   matching Material icon (Material Icons Round). Icons that have no match are left exactly as they were.
   Runs on load and watches the page, so icons injected later by scripts are converted too. */
(function () {
  'use strict';
  var MAP = {"bi-123":"pin","bi-archive-fill":"archive","bi-arrow-clockwise":"refresh","bi-arrow-counterclockwise":"replay","bi-arrow-left":"arrow_back","bi-arrow-repeat":"autorenew","bi-arrow-right-circle":"arrow_circle_right","bi-arrow-up-circle":"arrow_circle_up","bi-arrow-up-circle-fill":"arrow_circle_up","bi-arrows-fullscreen":"fullscreen","bi-aspect-ratio":"aspect_ratio","bi-award-fill":"workspace_premium","bi-bank":"account_balance","bi-bell":"notifications","bi-bell-slash":"notifications_off","bi-bookmark-check":"bookmark_added","bi-bounding-box":"crop_free","bi-box-arrow-in-right":"login","bi-box-arrow-up-right":"open_in_new","bi-briefcase-fill":"work","bi-building":"apartment","bi-building-check":"domain_verification","bi-buildings":"apartment","bi-buildings-fill":"apartment","bi-calendar-check-fill":"event_available","bi-calendar-day":"today","bi-calendar-event":"event","bi-calendar-x":"event_busy","bi-calendar-x-fill":"event_busy","bi-calendar2-check":"event_available","bi-calendar2-check-fill":"event_available","bi-calendar3":"calendar_month","bi-card-list":"list_alt","bi-card-text":"article","bi-cash":"payments","bi-cash-coin":"payments","bi-cash-stack":"payments","bi-check-circle":"check_circle","bi-check-circle-fill":"check_circle","bi-check-lg":"check","bi-check2":"check","bi-check2-all":"done_all","bi-check2-circle":"check_circle","bi-check2-square":"check_box","bi-chevron-left":"chevron_left","bi-chevron-right":"chevron_right","bi-clipboard-check":"assignment_turned_in","bi-clipboard-pulse":"monitor_heart","bi-clock":"schedule","bi-clock-fill":"schedule","bi-clock-history":"history","bi-cloud-slash":"cloud_off","bi-coin":"paid","bi-collection":"collections_bookmark","bi-compass":"explore","bi-cone-striped":"construction","bi-credit-card":"credit_card","bi-credit-card-2-front-fill":"credit_card","bi-currency-rupee":"currency_rupee","bi-dash-circle":"remove_circle","bi-diagram-2":"account_tree","bi-diagram-3":"account_tree","bi-diagram-3-fill":"account_tree","bi-download":"download","bi-envelope":"mail","bi-envelope-arrow-up":"forward_to_inbox","bi-envelope-fill":"mail","bi-envelope-paper-fill":"mail","bi-exclamation-circle-fill":"error","bi-exclamation-octagon":"dangerous","bi-exclamation-octagon-fill":"dangerous","bi-exclamation-triangle":"warning","bi-exclamation-triangle-fill":"warning","bi-eye":"visibility","bi-eye-fill":"visibility","bi-file-earmark-arrow-down":"file_download","bi-file-earmark-check":"task","bi-file-earmark-check-fill":"task","bi-file-earmark-excel":"table_chart","bi-file-earmark-image-fill":"image","bi-file-earmark-pdf":"picture_as_pdf","bi-file-earmark-pdf-fill":"picture_as_pdf","bi-file-earmark-spreadsheet":"table_chart","bi-file-earmark-x":"cancel","bi-filetype-csv":"table_chart","bi-flag":"flag","bi-flag-fill":"flag","bi-floppy":"save","bi-floppy-fill":"save","bi-funnel":"filter_alt","bi-gear":"settings","bi-geo-alt-fill":"place","bi-graph-up-arrow":"trending_up","bi-grid":"grid_view","bi-grid-3x3-gap":"grid_view","bi-grid-3x3-gap-fill":"grid_view","bi-hash":"tag","bi-hdd-network":"dns","bi-hourglass-split":"hourglass_top","bi-house-door-fill":"home","bi-image":"image","bi-image-fill":"image","bi-inbox":"inbox","bi-infinity":"all_inclusive","bi-info-circle":"info","bi-info-circle-fill":"info","bi-journal-text":"article","bi-layers":"layers","bi-list-columns-reverse":"view_list","bi-list-ul":"format_list_bulleted","bi-lock":"lock","bi-lock-fill":"lock","bi-magic":"auto_fix_high","bi-map":"map","bi-map-fill":"map","bi-patch-check":"verified","bi-patch-check-fill":"verified","bi-pause-circle":"pause_circle","bi-pencil":"edit","bi-pencil-fill":"edit","bi-pencil-square":"edit_note","bi-people":"group","bi-people-fill":"group","bi-percent":"percent","bi-person-badge":"badge","bi-person-badge-fill":"badge","bi-person-bounding-box":"face","bi-person-check":"how_to_reg","bi-person-check-fill":"how_to_reg","bi-person-fill":"person","bi-person-gear":"manage_accounts","bi-person-plus":"person_add","bi-person-vcard":"badge","bi-person-vcard-fill":"badge","bi-person-x-fill":"person_off","bi-pie-chart-fill":"pie_chart","bi-pin-map-fill":"place","bi-play-circle":"play_circle","bi-plug":"power","bi-plus-circle":"add_circle","bi-plus-lg":"add","bi-plus-square-fill":"add_box","bi-power":"power_settings_new","bi-printer":"print","bi-receipt":"receipt_long","bi-receipt-cutoff":"receipt_long","bi-rulers":"straighten","bi-save":"save","bi-search":"search","bi-send":"send","mdi-shield-half-full":"security","bi-shield-check":"verified_user","bi-shield-check-fill":"verified_user","bi-shield-exclamation":"gpp_maybe","bi-shield-lock":"shield","bi-slash-circle":"block","bi-slash-circle-fill":"block","bi-sliders":"tune","bi-star":"star","bi-star-fill":"star","bi-stars":"auto_awesome","bi-sticky":"sticky_note_2","bi-tag-fill":"sell","bi-ticket-perforated":"confirmation_number","bi-ticket-perforated-fill":"confirmation_number","bi-toggles":"toggle_on","bi-trash":"delete","bi-trash-fill":"delete","bi-trash3":"delete","bi-trophy-fill":"emoji_events","bi-truck":"local_shipping","bi-unlock":"lock_open","bi-unlock-fill":"lock_open","bi-upload":"upload","bi-view-list":"view_list","bi-wallet2":"account_balance_wallet","bi-whatsapp":"chat","bi-x-circle":"cancel","bi-x-circle-fill":"cancel","bi-x-lg":"close","bi-x-octagon-fill":"cancel","bi-zoom-in":"zoom_in","bi-zoom-out":"zoom_out","fa-arrow-down":"arrow_downward","fa-arrow-left":"arrow_back","fa-arrow-right":"arrow_forward","fa-arrow-up":"arrow_upward","fa-ban":"block","fa-bell":"notifications","fa-book":"menu_book","fa-book-open":"menu_book","fa-border-all":"grid_on","fa-building":"apartment","fa-calendar":"calendar_month","fa-calendar-alt":"calendar_month","fa-calendar-check":"event_available","fa-calendar-day":"today","fa-camera":"photo_camera","fa-chart-line":"show_chart","fa-check":"check","fa-check-circle":"check_circle","fa-chevron-right":"chevron_right","fa-circle":"circle","fa-clock":"schedule","fa-clone":"content_copy","fa-cloud-upload-alt":"cloud_upload","fa-coins":"paid","fa-copy":"content_copy","fa-credit-card":"credit_card","fa-cubes":"view_in_ar","fa-diagram-project":"account_tree","fa-dollar-sign":"currency_rupee","fa-envelope":"mail","fa-exclamation-circle":"error","fa-exclamation-triangle":"warning","fa-external-link-alt":"open_in_new","fa-eye":"visibility","fa-facebook-f":"public","fa-file-download":"file_download","fa-file-invoice":"receipt_long","fa-file-invoice-dollar":"receipt_long","fa-file-pdf":"picture_as_pdf","fa-file-upload":"file_upload","fa-fingerprint":"fingerprint","fa-flag":"flag","fa-gift":"card_giftcard","fa-hand-holding-dollar":"volunteer_activism","fa-hand-holding-usd":"volunteer_activism","fa-hand-pointer":"touch_app","fa-hashtag":"tag","fa-headset":"support_agent","fa-history":"history","fa-home":"home","fa-hourglass-half":"hourglass_bottom","fa-house":"home","fa-id-card":"badge","fa-inbox":"inbox","fa-indian-rupee-sign":"currency_rupee","fa-info":"info","fa-info-circle":"info","fa-key":"key","fa-layer-group":"layers","fa-link":"link","fa-linkedin-in":"public","fa-list":"list","fa-list-check":"checklist","fa-lock":"lock","fa-long-arrow-right":"arrow_right_alt","fa-magnifying-glass":"search","fa-map-location-dot":"map","fa-map-marker-alt":"place","fa-minus":"remove","fa-mobile-alt":"smartphone","fa-money-bill-wave":"payments","fa-paper-plane":"send","fa-pencil-alt":"edit","fa-people-group":"groups","fa-phone":"call","fa-plus":"add","fa-qrcode":"qr_code","fa-receipt":"receipt_long","fa-redo":"redo","fa-rupee-sign":"currency_rupee","fa-save":"save","fa-search-dollar":"manage_search","fa-seedling":"eco","fa-shield-alt":"shield","fa-sliders-h":"tune","fa-spinner":"autorenew","fa-sync":"sync","fa-sync-alt":"sync","fa-tachometer-alt":"speed","fa-tag":"sell","fa-times":"close","fa-times-circle":"cancel","fa-toggle-on":"toggle_on","fa-trash":"delete","fa-trash-alt":"delete","fa-university":"account_balance","fa-unlock-alt":"lock_open","fa-upload":"upload","fa-user-edit":"edit","fa-user-plus":"person_add","fa-user-slash":"person_off","fa-user-tag":"sell","fa-users":"group","fa-wallet":"account_balance_wallet","fa-x-twitter":"public","fa-youtube":"smart_display","feather:activity":"show_chart","feather:alert-circle":"error","feather:arrow-down-circle":"arrow_circle_down","feather:arrow-right":"arrow_forward","feather:award":"workspace_premium","feather:inbox":"inbox","feather:bar-chart-2":"bar_chart","feather:bell":"notifications","feather:bell-off":"notifications_off","feather:book-open":"menu_book","feather:box":"inventory_2","feather:briefcase":"work","feather:calendar":"calendar_month","feather:check":"check","feather:check-circle":"check_circle","feather:chevron-right":"chevron_right","feather:clipboard":"content_paste","feather:clock":"schedule","feather:columns":"view_column","feather:credit-card":"credit_card","feather:crop":"crop","feather:file-plus":"note_add","feather:file-text":"description","feather:gift":"card_giftcard","feather:git-merge":"merge","feather:home":"home","feather:image":"image","feather:info":"info","feather:list":"list","feather:lock":"lock","feather:log-in":"login","feather:log-out":"logout","feather:menu":"menu","feather:minus":"remove","feather:monitor":"desktop_windows","feather:moon":"dark_mode","feather:name":"badge","feather:pie-chart":"pie_chart","feather:plus":"add","feather:pocket":"inventory_2","feather:send":"send","feather:server":"dns","feather:settings":"settings","feather:sun":"light_mode","feather:tag":"sell","feather:target":"track_changes","feather:tool":"build","feather:trending-up":"trending_up","feather:user":"person","feather:user-check":"how_to_reg","feather:user-plus":"person_add","feather:users":"group","feather:x":"close","feather:x-circle":"cancel","mdi-account-cash-outline":"payments","mdi-account-group-outline":"groups","mdi-account-multiple-outline":"group","mdi-account-tie":"work","mdi-alert-circle-outline":"error","mdi-arrow-left":"arrow_back","mdi-arrow-right-circle-outline":"arrow_circle_right","mdi-bank-outline":"account_balance","mdi-bank-transfer":"account_balance","mdi-bank-transfer-out":"account_balance","mdi-basket":"shopping_basket","mdi-calculator-variant-outline":"calculate","mdi-calendar-alert":"event_busy","mdi-cancel":"cancel","mdi-cash-lock":"lock","mdi-cash-multiple":"payments","mdi-cash-refund":"currency_exchange","mdi-cash-remove":"money_off","mdi-check-all":"done_all","mdi-check-circle-outline":"check_circle","mdi-check-decagram":"verified","mdi-chevron-down":"expand_more","mdi-chevron-right":"chevron_right","mdi-chevron-up":"expand_less","mdi-circle-small":"fiber_manual_record","mdi-clock-alert-outline":"schedule","mdi-clock-check-outline":"check_circle","mdi-clock-outline":"schedule","mdi-close":"close","mdi-close-circle-outline":"cancel","mdi-close-octagon-outline":"dangerous","mdi-cloud-upload-outline":"cloud_upload","mdi-cog-outline":"settings","mdi-currency-inr":"currency_rupee","mdi-download":"download","mdi-eye-outline":"visibility","mdi-file-certificate-outline":"workspace_premium","mdi-file-clock-outline":"pending_actions","mdi-file-document-edit-outline":"edit_note","mdi-file-document-multiple-outline":"file_copy","mdi-file-document-outline":"description","mdi-file-download-outline":"file_download","mdi-file-pdf-box":"picture_as_pdf","mdi-file-upload-outline":"file_upload","mdi-format-list-bulleted":"format_list_bulleted","mdi-gavel":"gavel","mdi-history":"history","mdi-home-city-outline":"location_city","mdi-image-plus":"add_photo_alternate","mdi-information-outline":"info","mdi-lightning-bolt":"bolt","mdi-loading":"autorenew","mdi-lock-clock":"lock_clock","mdi-magnify-plus-outline":"zoom_in","mdi-notebook-edit-outline":"edit_note","mdi-open-in-new":"open_in_new","mdi-percent-outline":"percent","mdi-progress-clock":"pending","mdi-receipt":"receipt_long","mdi-receipt-text-outline":"receipt_long","mdi-send-outline":"send","mdi-shield-check-outline":"verified_user","mdi-ticket-percent-outline":"local_offer","mdi-timer-sand":"hourglass_top","mdi-transfer":"swap_horiz","mdi-trending-up":"trending_up","mdi-upload":"upload","mdi-upload-outline":"upload","mdi-wallet-outline":"account_balance_wallet","uil-angle-down":"expand_more","uil-angle-left":"chevron_left","uil-angle-right":"chevron_right","uil-arrow-circle-down":"arrow_circle_down","uil-arrow-circle-up":"arrow_circle_up","uil-arrow-down":"arrow_downward","uil-arrow-growth":"trending_up","uil-arrow-left":"arrow_back","uil-award":"workspace_premium","uil-ban":"block","uil-bill":"receipt","uil-book-open":"menu_book","uil-briefcase":"work","uil-building":"apartment","uil-calculator-alt":"calculate","uil-calendar-alt":"calendar_month","uil-camera":"photo_camera","uil-card-atm":"atm","uil-chart-growth":"trending_up","uil-chart-pie":"pie_chart","uil-check":"check","uil-check-circle":"check_circle","uil-circle":"circle","uil-clock":"schedule","uil-clock-nine":"schedule","uil-cog":"settings","uil-coins":"paid","uil-comment-alt-message":"chat","uil-copy":"content_copy","uil-credit-card":"credit_card","uil-download-alt":"download","uil-edit":"edit","uil-edit-alt":"edit","uil-envelope":"mail","uil-exchange":"swap_horiz","uil-exclamation-circle":"error","uil-exclamation-octagon":"dangerous","uil-exclamation-triangle":"warning","uil-expand-arrows-alt":"open_in_full","uil-external-link-alt":"open_in_new","uil-eye":"visibility","uil-file-alt":"description","uil-file-download-alt":"file_download","uil-file-times":"cancel","uil-flask":"science","uil-folder":"folder","uil-folder-open":"folder_open","uil-folder-upload":"drive_folder_upload","uil-home-alt":"home","uil-hourglass":"hourglass_top","uil-image-slash":"hide_image","uil-image-upload":"add_photo_alternate","uil-image-v":"image","uil-images":"collections","uil-inbox":"inbox","uil-info-circle":"info","uil-invoice":"receipt_long","uil-key-skeleton":"key","uil-key-skeleton-alt":"key","uil-layers":"layers","uil-link":"link","uil-link-add":"add_link","uil-link-alt":"link","uil-link-broken":"link_off","uil-location-arrow":"near_me","uil-location-pin-alt":"place","uil-location-point":"place","uil-lock":"lock","uil-map":"map","uil-map-pin-alt":"place","uil-money-withdraw":"payments","uil-notes":"notes","uil-pen":"edit","uil-phone":"call","uil-plus":"add","uil-plus-circle":"add_circle","uil-postcard":"mail","uil-qrcode-scan":"qr_code_scanner","uil-receipt":"receipt_long","uil-receipt-alt":"receipt_long","uil-redo":"redo","uil-repeat":"repeat","uil-rupee-sign":"currency_rupee","uil-save":"save","uil-search":"search","uil-shield-check":"verified_user","uil-sitemap":"account_tree","uil-sliders-v-alt":"tune","uil-spinner-alt":"autorenew","uil-tag-alt":"sell","uil-times":"close","uil-times-circle":"cancel","uil-toggle-on":"toggle_on","uil-transaction":"swap_horiz","uil-trash-alt":"delete","uil-trophy":"emoji_events","uil-upload":"upload","uil-user":"person","uil-user-arrows":"swap_horiz","uil-user-check":"how_to_reg","uil-user-circle":"account_circle","uil-user-plus":"person_add","uil-users-alt":"group","uil-wallet":"account_balance_wallet","uil-whatsapp":"chat"};
  var LIB = /^(fa|fas|far|fab|fal|fad|fa-solid|fa-regular|fa-brands|uil|bi|mdi|feather)$|^(fa|uil|bi|mdi)-/;
  var SIZES = { 'fa-2x': '2em', 'fa-3x': '3em', 'fa-4x': '4em', 'fa-lg': '1.4em', 'fa-sm': '.85em', 'fa-xs': '.7em' };
  var SPIN = { 'fa-spin': 1, 'fa-pulse': 1, 'mdi-spin': 1, 'bi-spin': 1 };
  var SEL = '[class*="fa-"],[class*="uil-"],[class*="bi-"],[class*="mdi-"],i[data-feather],svg.feather';

  function fromClasses(el) {
    var list = el.classList, hit = null;
    for (var i = 0; i < list.length; i++) { if (MAP[list[i]]) { hit = list[i]; break; } }
    return hit;
  }

  function build(el, glyph, extraClass, size) {
    var i = document.createElement('i');
    i.className = 'mi ' + extraClass;
    i.setAttribute('data-mi', glyph);
    i.setAttribute('aria-hidden', 'true');
    i.textContent = glyph;
    if (size) i.style.fontSize = size;
    var st = el.getAttribute && el.getAttribute('style');
    if (st) i.style.cssText += ';' + st.replace(/(^|;)\s*(width|height|stroke[^:]*|fill)\s*:[^;]*/gi, '');
    if (size) i.style.fontSize = size;
    return i;
  }

  function convert(el) {
    if (!el || el.nodeType !== 1 || el.closest('script,style,textarea,[data-keep-icon]')) return;
    var tag = el.tagName.toLowerCase();

    // Feather: <i data-feather> before replace(), <svg class="feather feather-x"> after it.
    if (el.hasAttribute('data-feather') || (tag === 'svg' && el.classList.contains('feather'))) {
      var name = el.getAttribute('data-feather');
      if (!name) { var m = /feather-([a-z0-9-]+)/.exec(el.getAttribute('class') || ''); name = m && m[1]; }
      var g = name && MAP['feather:' + name];
      if (!g) return;
      var keep = [].filter.call(el.classList, function (c) { return !/^feather/.test(c); }).join(' ');
      var size = null;
      if (tag === 'svg') {
        var w = parseFloat(el.style.width) || parseFloat(el.getAttribute('width'));
        if (w && w !== 24) size = w + 'px';
      } else { var sw = parseFloat(el.style.width); if (sw) size = sw + 'px'; }
      var ni = build(el, g, keep, size);
      if (tag === 'svg' && !size && el.getAttribute('width') === '24' && !el.getAttribute('class').match(/icon-/)) ni.style.fontSize = '24px';
      el.replaceWith(ni);
      return;
    }

    if (tag === 'svg' || tag === 'path' || el.classList.contains('mi')) return;
    var hit = fromClasses(el);
    if (!hit) return;
    // Only icon elements: no visible text inside.
    if (el.children.length && !el.querySelector(':scope > .mi')) return;
    var txt = el.textContent.trim();
    if (txt && !el.hasAttribute('data-mi-done')) return;

    var glyph = MAP[hit], extra = [], size2 = null, spin = false;
    [].forEach.call(el.classList, function (c) {
      if (SIZES[c]) { size2 = SIZES[c]; return; }
      if (SPIN[c]) { spin = true; return; }
      if (LIB.test(c)) return;
      extra.push(c);
    });
    el.className = 'mi ' + extra.join(' ') + (spin ? ' mi-spin' : '');
    el.textContent = glyph;
    el.setAttribute('data-mi', glyph);
    el.setAttribute('data-mi-done', '1');
    el.setAttribute('aria-hidden', 'true');
    if (size2) el.style.fontSize = size2;
  }

  function scan(root) {
    if (!root) return;
    if (root.nodeType === 1 && root.matches && root.matches(SEL)) convert(root);
    var all = (root.querySelectorAll ? root.querySelectorAll(SEL) : []);
    for (var i = 0; i < all.length; i++) convert(all[i]);
  }

  var queue = [], pending = false;
  function flush() { pending = false; var q = queue; queue = []; q.forEach(function (n) { if (n.isConnected !== false) scan(n); }); }
  function schedule(n) { queue.push(n); if (!pending) { pending = true; (window.requestAnimationFrame || setTimeout)(flush); } }

  var mo = new MutationObserver(function (list) {
    list.forEach(function (r) {
      if (r.type === 'childList') { r.addedNodes.forEach(function (n) { if (n.nodeType === 1) schedule(n); }); }
      else if (r.type === 'attributes' && r.target.nodeType === 1) {
        var t = r.target;
        // a script re-assigned the class of an icon we already converted
        if (t.hasAttribute('data-mi-done') && !t.classList.contains('mi')) { t.textContent = ''; t.removeAttribute('data-mi-done'); schedule(t); }
        else if (!t.classList.contains('mi') && t.matches(SEL)) schedule(t);
      }
    });
  });

  function start() {
    scan(document.body);
    mo.observe(document.body, { childList: true, subtree: true, attributes: true, attributeFilter: ['class', 'data-feather'] });
  }
  if (document.body) { start(); } else { document.addEventListener('DOMContentLoaded', start); }
  document.addEventListener('DOMContentLoaded', function () { scan(document.body); });
  window.addEventListener('load', function () { scan(document.body); });
  window.angcIcons = { scan: scan };
})();
