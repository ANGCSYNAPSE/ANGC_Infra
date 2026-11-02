<?php /** Shared closing: footer, cookie banner, small scripts. */ ?>
<footer class="ng-footer">
    <div class="ng-wrap">
        <div class="cols">
            <div>
                <img class="logo" src="<?= base_url('assets/logo/angc-logo-white.png') ?>" alt="ANGC INFRA">
                <p>We build what's next. Nivara Grand — plotting project in Keshwana-Rajput, Behror-Kotputli, Rajasthan, on the NH-48 Delhi–Jaipur corridor.</p>
            </div>
            <div>
                <h4>Explore</h4>
                <ul>
                    <li><a href="<?= site_url('/') ?>">Home</a></li>
                    <li><a href="<?= site_url('about') ?>">About us</a></li>
                    <li><a href="<?= site_url('projects') ?>">Projects</a></li>
                    <li><a href="<?= site_url('faq') ?>">FAQ</a></li>
                    <li><a href="<?= site_url('contact') ?>">Contact</a></li>
                    <li><a href="<?= site_url('login') ?>">Member login</a></li>
                </ul>
            </div>
            <div>
                <h4>Policies</h4>
                <ul>
                    <li><a href="<?= site_url('tnc') ?>">Terms &amp; Conditions</a></li>
                    <li><a href="<?= site_url('privacy') ?>">Privacy Policy</a></li>
                    <li><a href="<?= site_url('cookie-policy') ?>">Cookie Policy</a></li>
                    <li><a href="#" onclick="if(window.gsiplCookiePrefs){return window.gsiplCookiePrefs();}return false;">Cookie Preferences</a></li>
                    <li><a href="<?= site_url('refund') ?>">Refund / Return Policy</a></li>
                    <li><a href="<?= site_url('cancellation') ?>">Cancellation Policy</a></li>
                </ul>
            </div>
            <div>
                <h4>Reach us</h4>
                <ul>
                    <li>1101, 11th floor, Tower 4, Corporate Greens<br>Sector 74A, Southern Peripheral Road<br>Gurugram, Haryana, India</li>
                    <li><a href="tel:+919999900943">+91 99999 00943</a></li>
                    <li><a href="mailto:angcinfra@gmail.com">angcinfra@gmail.com</a></li>
                    <li>Mon – Sat, 09:30 AM – 06:30 PM IST</li>
                </ul>
            </div>
        </div>
        <div class="bottom">
            <span>&copy; <?= date('Y') ?> ANGC Infra. All rights reserved.</span>
            <span>Powered by <a href="https://www.angcsynapse.com/" target="_blank" rel="noopener noreferrer">ANGC Synapse</a></span>
        </div>
    </div>
</footer>
<?= view('partials/cookie_consent') ?>
<script>
(function () {
    var h = document.getElementById('ngHeader');
    function onScroll() { h.classList.toggle('is-scrolled', window.scrollY > 40); }
    onScroll(); window.addEventListener('scroll', onScroll, { passive: true });
    var nav = document.getElementById('ngNav'), b = document.getElementById('ngBurger'), c = document.getElementById('ngNavClose');
    function setOpen(o) { nav.classList.toggle('is-open', o); b.setAttribute('aria-expanded', o ? 'true' : 'false'); document.body.style.overflow = o ? 'hidden' : ''; }
    b.addEventListener('click', function () { setOpen(true); });
    c.addEventListener('click', function () { setOpen(false); });
    nav.addEventListener('click', function (e) { if (e.target.tagName === 'A') setOpen(false); });
})();
</script>
<!-- Website chat assistant (bottom-right). Public website only: not loaded in the member, staff or admin areas. -->
<script src="https://chatbotbe.digitalmbg.com/webchat/embed.js?channelKey=fdFtgUAEI3pI8ovwuZNErlirjNLLHVir" async></script>
</body>
</html>
