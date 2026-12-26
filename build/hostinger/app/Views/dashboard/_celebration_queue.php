<?php
/**
 * Shared queue for the dashboard's full-screen celebration dialogs (rank upgrade,
 * payment verified, KYC reminder). Only ONE is ever open; the next opens by itself,
 * in the order they arrived, when the member closes the current one — no page refresh.
 *
 * A dialog calls  gsiplCelebrations.enqueue(key, start)  instead of opening itself
 * (start() must open it), and  gsiplCelebrations.done()  when the member closes it.
 * Included once, before the dialogs, from layouts/topbar.php.
 */
?>
<script>
(function () {
    if (window.gsiplCelebrations) return;
    var waiting = [], seen = {}, active = false;

    function pump() {
        if (active || !waiting.length) return;
        var next = waiting.shift();
        active = true;
        try { next.start(); } catch (e) { active = false; pump(); }
    }

    window.gsiplCelebrations = {
        // key: unique id of the thing being celebrated (a repeat of the same key is ignored).
        enqueue: function (key, start) {
            if (seen[key]) return false;
            seen[key] = true;
            waiting.push({ key: key, start: start });
            pump();                       // opens straight away when nothing else is open
            return true;
        },
        // The open dialog was closed: let the next one in after a short beat.
        done: function () { active = false; setTimeout(pump, 250); },
        busy: function () { return active; }
    };
})();
</script>
