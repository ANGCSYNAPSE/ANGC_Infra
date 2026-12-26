<?php
$data = [
    'pageTitle' => 'Cookie Policy',
    'metaDesc'  => 'How ANGC Infra uses cookies and similar technologies on the Nivara Grand website and member portal.',
    'active'    => '',
    'heroEyebrow' => 'Legal',
    'heroTitle'   => 'Cookie Policy',
];
echo view('site/_top', $data);
echo view('site/_hero', $data);
?>
<main>
    <section class="ng-section">
        <div class="ng-wrap-narrow ng-prose">
            <p class="ng-updated">Last updated: <?= date('F Y') ?></p>
<p>
                        This Cookie Policy explains how <strong>ANGC Infra</strong>
                        (&ldquo;ANGC Infra&rdquo;, &ldquo;Company&rdquo;, &ldquo;we&rdquo;, &ldquo;us&rdquo;, &ldquo;our&rdquo;)
                        uses cookies and similar technologies on our website and web application (together, the
                        &ldquo;Platform&rdquo;). It should be read together with our
                        <a href="<?= site_url('privacy') ?>">Privacy Policy</a>. We process personal data in accordance
                        with the Digital Personal Data Protection Act, 2023 (&ldquo;DPDP Act&rdquo;) and other applicable
                        Indian laws.
                    </p>

                    <h2>What are cookies?</h2>
                    <p>
                        Cookies are small text files placed on your device when you visit a website. They are widely used
                        to make websites work, to work more efficiently, and to provide information to the site owners.
                        Similar technologies such as local storage, pixels and tags may be used for the same purposes; in
                        this policy we refer to all of them as &ldquo;cookies&rdquo;.
                    </p>

                    <h2>How we use cookies</h2>
                    <p>We use cookies to:</p>
                    <ul>
                        <li>keep you signed in and keep your session secure;</li>
                        <li>remember your preferences and settings;</li>
                        <li>understand how the Platform is used so we can improve it;</li>
                        <li>personalise content and, where permitted, measure and improve our marketing.</li>
                    </ul>

                    <h2>Categories of cookies we use</h2>
                    <table>
                        <thead>
                            <tr><th>Category</th><th>Purpose</th><th>Consent</th></tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><strong>Strictly necessary</strong></td>
                                <td>Enable core functionality such as secure log-in, account access, forms and payments. The Platform cannot function properly without these.</td>
                                <td>Always active (no consent required)</td>
                            </tr>
                            <tr>
                                <td><strong>Functional</strong></td>
                                <td>Remember choices you make (such as language or region) to give you a more personalised experience.</td>
                                <td>Requires your consent</td>
                            </tr>
                            <tr>
                                <td><strong>Analytics / performance</strong></td>
                                <td>Help us understand how visitors use the Platform (for example, pages visited and errors) so we can improve it.</td>
                                <td>Requires your consent</td>
                            </tr>
                            <tr>
                                <td><strong>Advertising / third-party</strong></td>
                                <td>Used to make advertising more relevant and to measure campaigns. We may share limited usage data with partners such as Google.</td>
                                <td>Requires your consent</td>
                            </tr>
                        </tbody>
                    </table>

                    <h2>Third-party cookies</h2>
                    <p>
                        Some cookies are set by third parties that provide services on our behalf (for example, analytics
                        and advertising providers such as Google). Any sharing of usage data is carried out in compliance
                        with applicable data protection regulations. These third parties operate under their own privacy
                        and cookie policies.
                    </p>

                    <h2>Your consent</h2>
                    <p>
                        When you first visit the Platform, we show a consent banner. By clicking
                        &ldquo;Accept&rdquo;, you consent to our use of non-essential cookies as described above. If you
                        click &ldquo;Close&rdquo;, only strictly necessary cookies will be used. Your choice is valid for
                        <strong>twelve (12) months</strong>, after which we will ask again.
                    </p>

                    <div class="ng-callout">
                        <p>
                            You can review or change your choice at any time using
                            <a href="#" onclick="if(window.gsiplCookiePrefs){return window.gsiplCookiePrefs();}return false;">Cookie Preferences</a>.
                        </p>
                    </div>

                    <h2>Managing cookies in your browser</h2>
                    <p>
                        You can also control cookies through your browser settings — blocking or deleting cookies, or
                        asking to be notified before one is set. Please note that if you disable strictly necessary
                        cookies, some parts of the Platform may not work as intended. Guidance is available in the help
                        pages of your browser (Chrome, Safari, Firefox, Edge and others).
                    </p>

                    <h2>Your rights under the DPDP Act, 2023</h2>
                    <p>
                        Subject to the DPDP Act, you have the right to access, correct, update and erase your personal
                        data, to withdraw consent, and to grievance redressal. To exercise these rights, or for any
                        questions about this policy, please contact us at
                        <a href="mailto:angcinfra@gmail.com">angcinfra@gmail.com</a>.
                    </p>

                    <h2>Changes to this policy</h2>
                    <p>
                        We may update this Cookie Policy from time to time to reflect changes in technology, law or our
                        practices. The &ldquo;Last updated&rdquo; date at the top indicates when it was last revised.
                    </p>

                    <a class="ng-btn" href="<?= site_url('privacy') ?>">Read our Privacy Policy</a>
                </div>
        </div>
    </section>
</main>
<?= view('site/_bottom') ?>
