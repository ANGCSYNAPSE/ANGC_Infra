<?php
$data = [
    'pageTitle' => 'About Us',
    'metaDesc'  => 'ANGC Infra is a design-led development company creating enduring, investment-conscious spaces along India\'s strategic growth corridors.',
    'active'    => 'about',
    'heroEyebrow' => 'About ANGC Infra',
    'heroTitle'   => "We build what's next.",
    'heroLead'    => 'A design-led development company creating enduring, investment-conscious spaces along India\'s strategic growth corridors.',
    'heroImage'   => 'assets/images/hero-landscape.webp',
];
echo view('site/_top', $data);
echo view('site/_hero', $data);
?>
<main>
    <section class="ng-section">
        <div class="ng-wrap ng-grid-2">
            <div>
                <p class="ng-eyebrow">Who we are</p>
                <h2 class="ng-h2">Backed by experience, execution and locations built for growth.</h2>
                <p>ANGC Infra is an emerging Indian real-estate development company. Our first major project is <strong>Nivara Grand</strong> in Keshwana-Rajput, Behror-Kotputli, Rajasthan.</p>
                <p>With an established presence across Delhi NCR and Rajasthan and a track record of completed developments, we bring on-ground expertise to every project. Our developments are designed around real infrastructure, employment and demand — creating assets positioned for long-term value and sustainable growth.</p>
            </div>
            <img class="ng-img" src="<?= base_url('assets/images/nivara-aerial-drone.webp') ?>" alt="Aerial view of the Nivara Grand site" loading="lazy">
        </div>
    </section>

    <section class="ng-section alt">
        <div class="ng-wrap">
            <p class="ng-eyebrow">What we stand for</p>
            <h2 class="ng-h2">Planning. Execution. Accountability.</h2>
            <div class="ng-grid-3" style="margin-top:34px">
                <div class="ng-card"><div class="num">01</div><h3>Strategic locations</h3><p>We build on the NH-48 and Neemrana–Behror industrial corridor, where highways meet industry and real estate follows.</p></div>
                <div class="ng-card"><div class="num">02</div><h3>Design-led plots</h3><p>Plots from 100 to 186 sq. yards in a consistent proportion, laid out for clear access, rental potential and easy building.</p></div>
                <div class="ng-card"><div class="num">03</div><h3>Transparent delivery</h3><p>A promise is only as good as its delivery. We work to deliver on schedule, with on-ground transparency and accountability.</p></div>
            </div>
        </div>
    </section>

    <section class="ng-section">
        <div class="ng-wrap ng-grid-2">
            <img class="ng-img" src="<?= base_url('assets/images/construction-workers.webp') ?>" alt="Construction in progress" loading="lazy">
            <div>
                <p class="ng-eyebrow">Our focus</p>
                <h2 class="ng-h2">Strategic development &amp; high-yield rental infrastructure.</h2>
                <ul class="ng-list">
                    <li>Land and plotting projects in growth corridors with real infrastructure and employment demand.</li>
                    <li>Investor-focused formats, from land-only plots to turnkey rental units.</li>
                    <li>Clear payment structures and bank-loan assistance from recognised institutions.</li>
                    <li>One member portal to manage your profile, plot bookings and payments.</li>
                </ul>
                <p style="margin-top:28px"><a class="ng-btn" href="<?= site_url('projects') ?>">See our project &#8594;</a></p>
            </div>
        </div>
    </section>

    <section class="ng-section alt">
        <div class="ng-wrap" style="text-align:center">
            <p class="ng-eyebrow">Let's talk</p>
            <h2 class="ng-h2">Ready to take the next step?</h2>
            <p style="max-width:560px;margin:0 auto 28px">Speak with our team about plot sizes, current availability and a site visit.</p>
            <a class="ng-btn" href="<?= site_url('contact') ?>">Start a conversation &#8594;</a>
            <a class="ng-btn ghost" href="<?= site_url('login') ?>" style="margin-left:10px">Member login</a>
        </div>
    </section>
</main>
<?= view('site/_bottom') ?>
