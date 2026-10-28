<?php
/**
 * Member picker — live search with a selection that survives typing.
 *
 * Shared by the project-access screen and the member-list screen so the two
 * cannot drift apart. Emits the JS body only; the caller wraps it in <script>
 * and provides the matching markup ids (pa_search, pa_results, pa_basket,
 * grantForm, grantBtn, grantCount, pa_all, pa_clear, pa_clearsel, pa_hidden).
 *
 * Params:
 *   $searchUrl  JSON endpoint returning {success, query, count, members:[{id,name,detail}]}
 *   $title      confirm dialog title
 *   $question   confirm message; {n} and {s} are substituted
 *   $okLabel    confirm button label
 */
$searchUrl = $searchUrl ?? '';
$title     = $title     ?? 'Please confirm';
$question  = $question  ?? 'Apply to {n} member{s}?';
$okLabel   = $okLabel   ?? 'Confirm';
?>

(function () {
    // Absent entirely when the project is open to everyone — there is no
    // selection UI to drive in that mode.
    var form   = document.getElementById('grantForm');
    if (!form) return;

    var input  = document.getElementById('pa_search');
    var status = document.getElementById('pa_status');
    var body   = document.getElementById('pa_results');
    var allBox = document.getElementById('pa_all');
    var basket = document.getElementById('pa_basket');
    var wrap   = document.getElementById('pa_basket_wrap');
    var hidden = document.getElementById('pa_hidden');
    var btn    = document.getElementById('grantBtn');
    var count  = document.getElementById('grantCount');
    var URL    = <?= json_encode($searchUrl) ?>;

    // id -> name. The basket, not the checkboxes, is the source of truth: a
    // member selected under one search stays selected after the next one
    // replaces the visible rows.
    var chosen = new Map();

    function render() {
        var n = chosen.size;
        count.textContent = n;
        btn.disabled = (n === 0);
        wrap.style.display = n ? 'block' : 'none';

        basket.innerHTML = '';
        chosen.forEach(function (name, id) {
            var chip = document.createElement('span');
            chip.className = 'badge bg-primary d-inline-flex align-items-center gap-1';
            chip.style.fontWeight = '600';
            chip.textContent = name;
            var x = document.createElement('button');
            x.type = 'button';
            x.className = 'btn-close btn-close-white';
            x.style.fontSize = '.55rem';
            x.setAttribute('aria-label', 'Remove ' + name);
            x.addEventListener('click', function () { chosen.delete(id); syncBoxes(); render(); });
            chip.appendChild(x);
            basket.appendChild(chip);
        });

        // Rebuild the POST payload from the basket every time.
        hidden.innerHTML = '';
        chosen.forEach(function (_name, id) {
            var i = document.createElement('input');
            i.type = 'hidden'; i.name = 'user_ids[]'; i.value = id;
            hidden.appendChild(i);
        });
    }

    // Re-tick whatever is on screen and already in the basket.
    function syncBoxes() {
        body.querySelectorAll('.pa-chk').forEach(function (b) {
            b.checked = chosen.has(parseInt(b.value, 10));
        });
        if (allBox) {
            var boxes = body.querySelectorAll('.pa-chk');
            allBox.checked = boxes.length > 0 &&
                Array.prototype.every.call(boxes, function (b) { return b.checked; });
        }
    }

    body.addEventListener('change', function (e) {
        var b = e.target.closest('.pa-chk');
        if (!b) return;
        var id = parseInt(b.value, 10);
        if (b.checked) { chosen.set(id, b.dataset.name || ('Member #' + id)); }
        else           { chosen.delete(id); }
        syncBoxes();
        render();
    });

    if (allBox) allBox.addEventListener('change', function () {
        body.querySelectorAll('.pa-chk').forEach(function (b) {
            var id = parseInt(b.value, 10);
            if (allBox.checked) { chosen.set(id, b.dataset.name || ('Member #' + id)); }
            else                { chosen.delete(id); }
        });
        syncBoxes();
        render();
    });

    document.getElementById('pa_clearsel').addEventListener('click', function () {
        chosen.clear(); syncBoxes(); render();
    });

    function draw(members, q) {
        body.innerHTML = '';
        if (!members.length) {
            var tr = document.createElement('tr');
            tr.innerHTML = '<td colspan="2" class="text-muted small py-3">' +
                (q ? 'No members match “' + q.replace(/[<>&]/g, '') + '”.' : 'Every member already has access.') +
                '</td>';
            body.appendChild(tr);
            if (allBox) allBox.checked = false;
            return;
        }
        members.forEach(function (m) {
            var tr = document.createElement('tr');
            tr.dataset.id = m.id;

            var td1 = document.createElement('td');
            var chk = document.createElement('input');
            chk.type = 'checkbox'; chk.className = 'form-check-input pa-chk';
            chk.value = m.id; chk.dataset.name = m.name;
            td1.appendChild(chk);

            var td2 = document.createElement('td');
            // textContent throughout — member names are user data and must not
            // be interpolated into markup.
            var strong = document.createElement('div');
            strong.textContent = m.name;
            var sub = document.createElement('div');
            sub.className = 'text-muted small';
            sub.textContent = m.detail || '';
            td2.appendChild(strong); td2.appendChild(sub);

            tr.appendChild(td1); tr.appendChild(td2);
            body.appendChild(tr);
        });
        syncBoxes();
    }

    var timer = null, seq = 0;
    function go() {
        var q = input.value.trim();
        status.textContent = 'Searching…';
        var mine = ++seq;
        fetch(URL + '?q=' + encodeURIComponent(q), {
            credentials: 'same-origin',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.json(); })
        .then(function (j) {
            // Ignore a slow reply that arrives after a newer keystroke.
            if (mine !== seq) return;
            if (!j.success) { status.textContent = j.message || 'Search failed.'; return; }
            draw(j.members, j.query);
            status.textContent = j.count
                ? j.count + ' member' + (j.count === 1 ? '' : 's') + ' shown' + (j.query ? ' for “' + j.query + '”' : '')
                : (j.query ? 'No matches.' : 'Everyone already has access.');
        })
        .catch(function () {
            if (mine !== seq) return;
            status.textContent = 'Could not search. Check your connection and try again.';
        });
    }

    input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(go, 220);   // debounce; one request per pause, not per key
    });
    document.getElementById('pa_clear').addEventListener('click', function () {
        input.value = ''; go(); input.focus();
    });

    form.addEventListener('submit', function (e) {
        if (form.dataset.gscGo === '1') { return; }   // second pass, let it through
        e.preventDefault();

        var n = chosen.size;
        if (n === 0) { return; }

        // The shared dialog from partials/confirm_dialog, loaded by the topbar.
        // It is a promise, not a blocking boolean, so the submit is re-fired
        // after the answer rather than returned from.
        var names = [];
        chosen.forEach(function (name) { if (names.length < 6) names.push(name); });
        var detail = names.join(', ') + (n > names.length ? ' and ' + (n - names.length) + ' more' : '');

        var question = <?= json_encode($question) ?>
            .replace('{n}', n)
            .replace('{s}', n === 1 ? '' : 's');

        var ask = (typeof window.gsConfirm === 'function')
            ? window.gsConfirm({
                title:   <?= json_encode($title) ?>,
                message: question,
                detail:  detail,
                tone:    'primary',
                okLabel: <?= json_encode($okLabel) ?>
              })
            : Promise.resolve(true);

        ask.then(function (ok) {
            if (!ok) { return; }
            form.dataset.gscGo = '1';
            form.submit();
        });
    });

    syncBoxes();
    render();
}());
