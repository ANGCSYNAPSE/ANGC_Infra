<?php
$data = [
    'pageTitle' => 'Contact',
    'metaDesc'  => 'Contact ANGC Infra about Nivara Grand plots, availability and site visits.',
    'active'    => 'contact',
    'heroEyebrow' => 'Contact',
    'heroTitle'   => "Let's talk.",
    'heroLead'    => 'Speak with our team about plot sizes, current availability and a site visit.',
];
$flashOk  = session()->getFlashdata('contact_success');
$flashErr = session()->getFlashdata('contact_error');
$errs     = (array) session()->getFlashdata('contact_errors');
echo view('site/_top', $data);
echo view('site/_hero', $data);
?>
<main>
    <section class="ng-section">
        <div class="ng-wrap ng-grid-2" style="align-items:start">
            <div>
                <p class="ng-eyebrow">Get in touch</p>
                <h2 class="ng-h2">Send us a message</h2>
                <?php if ($flashOk): ?><div class="ng-callout"><p><?= esc($flashOk) ?></p></div><?php endif ?>
                <?php if ($flashErr): ?><div class="ng-callout" style="border-color:#b91c1c"><p><?= esc($flashErr) ?></p></div><?php endif ?>
                <?php foreach ($errs as $e): ?><div class="ng-callout" style="border-color:#b91c1c"><p><?= esc($e) ?></p></div><?php endforeach ?>
                <form class="ng-form" id="contact-form" action="<?= site_url('contact/send') ?>" method="POST" novalidate>
                    <?= csrf_field() ?>
                    <div class="row2">
                        <div class="field"><label for="name">Your name</label><input type="text" name="name" id="name" value="<?= esc(old('name')) ?>" required maxlength="120" placeholder="Full name"></div>
                        <div class="field"><label for="email2">Your email</label><input type="email" name="email" id="email2" value="<?= esc(old('email')) ?>" required maxlength="190" placeholder="you@example.com"></div>
                    </div>
                    <div class="row2">
                        <div class="field"><label for="phone">Mobile number</label><input type="tel" name="phone" id="phone" value="<?= esc(old('phone')) ?>" required maxlength="25" placeholder="10-digit mobile number"></div>
                        <div class="field"><label for="subject">Subject</label><input type="text" name="subject" id="subject" value="<?= esc(old('subject')) ?>" required maxlength="160" placeholder="How can we help?"></div>
                    </div>
                    <div class="field"><label for="message">Your message</label><textarea name="message" id="message" required maxlength="3000" placeholder="Tell us what you are looking for"><?= esc(old('message')) ?></textarea></div>
                    <button type="submit" class="ng-btn">Send message &#8594;</button>
                </form>
            </div>
            <div>
                <p class="ng-eyebrow">Corporate office</p>
                <h2 class="ng-h2">Find us</h2>
                <div class="ng-info">
                    <div class="item"><small>Address</small>1101, 11th floor, Tower 4, Corporate Greens,<br>Sector 74A, Southern Peripheral Road,<br>Gurugram, Haryana, India</div>
                    <div class="item"><small>Phone</small><a href="tel:+919999900943">+91 99999 00943</a></div>
                    <div class="item"><small>Email</small><a href="mailto:angcinfra@gmail.com">angcinfra@gmail.com</a></div>
                    <div class="item"><small>Working hours</small>Monday – Saturday, 09:30 AM – 06:30 PM IST</div>
                </div>
                <p style="margin-top:34px"><a class="ng-btn ghost" href="<?= site_url('faq') ?>">Read the FAQ</a></p>
            </div>
        </div>
    </section>
</main>
<script>
(function () {
    var form = document.getElementById('contact-form');
    if (!form) return;
    var toastTimer;
    function toast(msg, type) {
        var old = document.getElementById('ngToast'); if (old) old.remove();
        var t = document.createElement('div');
        t.id = 'ngToast'; t.className = 'ng-toast ' + type; t.setAttribute('role', 'alert'); t.textContent = msg;
        document.body.appendChild(t);
        clearTimeout(toastTimer); toastTimer = setTimeout(function () { t.remove(); }, 6000);
    }
    form.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (!form.checkValidity()) { form.reportValidity(); return; }
        var btn = form.querySelector('button[type="submit"]'), label = btn.innerHTML;
        btn.disabled = true; btn.textContent = 'Sending…';
        try {
            var res = await fetch(form.action, { method: 'POST', headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }, body: new FormData(form), credentials: 'same-origin' });
            var j = await res.json();
            var tok = form.querySelector('input[name="<?= esc(csrf_token()) ?>"]');
            if (j.ok) { form.reset(); toast(j.message || 'Thank you. Your enquiry has been received.', 'success'); }
            else { toast(j.message || 'Your enquiry could not be submitted. Please try again.', 'error'); }
            if (tok && j.csrf_token) tok.value = j.csrf_token;
        } catch (err) {
            toast('Your enquiry could not be submitted right now. Please try again shortly.', 'error');
        } finally { btn.disabled = false; btn.innerHTML = label; }
    });
})();
</script>
<?= view('site/_bottom') ?>
