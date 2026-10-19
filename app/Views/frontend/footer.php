<footer class="gt-footer-section footer-bg" style="padding:40px 0">
    <div class="container">
        <a href="<?= site_url('/') ?>"><img src="<?= base_url('assets/logo/angc-logo-dark.png') ?>" alt="Nivara Grand" width="240"></a>
        <p style="margin:20px 0;color:#fff">Nivara Grand · Plotting Project</p>
        <nav aria-label="Footer navigation" style="display:flex;flex-wrap:wrap;gap:20px;color:#fff">
            <?php foreach (['nivara-grand' => 'Our project', 'contact' => 'Contact', 'login' => 'Member login', 'privacy' => 'Privacy Policy', 'tnc' => 'Terms & Conditions', 'refund' => 'Refund Policy', 'cancellation' => 'Cancellation Policy', 'cookie-policy' => 'Cookie Policy'] as $path => $label): ?>
                <a href="<?= site_url($path) ?>"><?= esc($label) ?></a>
            <?php endforeach ?>
            <a href="#" onclick="if(window.gsiplCookiePrefs){return window.gsiplCookiePrefs();}return false;">Cookie Preferences</a>
        </nav>
        <p style="margin-top:25px;color:#fff">© <?= date('Y') ?> Nivara Grand. All rights reserved.</p>
    </div>
</footer>
<?= view('partials/cookie_consent') ?>
