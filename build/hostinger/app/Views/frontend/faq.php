<?php
$data = [
    'pageTitle' => 'FAQ',
    'metaDesc'  => 'Frequently asked questions about Nivara Grand plots, pricing, payment plans, registration and your member account.',
    'active'    => 'faq',
    'heroEyebrow' => 'Help',
    'heroTitle'   => 'Frequently asked questions',
    'heroLead'    => 'Quick answers about Nivara Grand, booking a plot and using your member account.',
];
$faqs = [
    'About the project' => [
        ['What is Nivara Grand?', 'Nivara Grand is ANGC Infra\'s plotting project in Keshwana-Rajput, Behror-Kotputli, Rajasthan, on the NH-48 Delhi–Jaipur economic corridor.'],
        ['Which plot sizes are available?', 'Residential plots range from 100 to 186 sq. yards in a similar approximate 45:20 proportion. Current availability is shown to members on the Purchase page and can be confirmed by our team.'],
        ['Can I buy land only?', 'Yes. Land-only plots are available. A turnkey 4-RK investor-living format is also offered on the same plots.'],
    ],
    'Pricing & payment' => [
        ['What is the price per square yard?', 'The launch price is ₹15,950 per sq. yd. and the standard rate is ₹21,000 per sq. yd. Final rates and availability are confirmed at the time of booking.'],
        ['How much do I pay to book?', 'You can start with a 10% booking commitment. The balance is paid under a structured milestone plan as shown for your booking.'],
        ['Is loan assistance available?', 'Yes. Bank loans are available from recognised financial institutions.'],
        ['What payment methods can I use?', 'You can pay online through the payment gateway, or by bank transfer to the company account shown on the Purchase page and submit the payment details for verification.'],
    ],
    'Registration, refunds & cancellation' => [
        ['When is my plot registered?', 'Registration is done in the name of the purchaser once the full payment is complete.'],
        ['Do you offer refunds or cancellations?', 'Please read our <a href="' . site_url('refund') . '">Refund Policy</a> and <a href="' . site_url('cancellation') . '">Cancellation Policy</a> before booking.'],
    ],
    'Your member account' => [
        ['How do I create an account?', 'Registration is through a referral link shared by an ANGC Infra broker or team member. Open the link, fill in your details and verify your email address.'],
        ['What is KYC and why is it needed?', 'KYC (PAN, Aadhaar and bank verification) confirms your identity. Withdrawals, credit notes and refunds stay locked until it is complete.'],
        ['I forgot my password.', 'Use the "Forgot password?" link on the <a href="' . site_url('login') . '">login page</a> and we will email you a reset link.'],
        ['How do I contact support?', 'Write to <a href="mailto:angcinfra@gmail.com">angcinfra@gmail.com</a>, call +91 99999 00943 (Mon – Sat, 09:30 AM – 06:30 PM IST), or use the <a href="' . site_url('contact') . '">contact form</a>.'],
    ],
];
echo view('site/_top', $data);
echo view('site/_hero', $data);
?>
<main>
    <section class="ng-section">
        <div class="ng-wrap-narrow ng-faq">
            <?php foreach ($faqs as $group => $items): ?>
                <h2 class="ng-h2" style="margin-top:40px;font-size:34px"><?= esc($group) ?></h2>
                <?php foreach ($items as [$q, $a]): ?>
                    <details>
                        <summary><?= esc($q) ?></summary>
                        <p><?= $a ?></p>
                    </details>
                <?php endforeach ?>
            <?php endforeach ?>
            <p style="margin-top:46px">Still have a question? <a class="ng-btn" href="<?= site_url('contact') ?>" style="margin-left:10px">Contact us &#8594;</a></p>
        </div>
    </section>
</main>
<?= view('site/_bottom') ?>
