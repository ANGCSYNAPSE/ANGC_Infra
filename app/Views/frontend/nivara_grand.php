<?php
$data = [
    'pageTitle' => 'Nivara Grand',
    'metaDesc'  => 'Nivara Grand — plotting project in Keshwana-Rajput, Behror-Kotputli, Rajasthan. Plots from 100 to 186 sq. yards on the NH-48 corridor.',
    'active'    => 'projects',
    'heroEyebrow' => 'Project 01 · Keshwana-Rajput, Rajasthan',
    'heroTitle'   => 'Nivara Grand',
    'heroLead'    => 'High-yield investor living and residential plots on the NH-48 Delhi–Jaipur economic corridor.',
    'heroImage'   => 'assets/images/hero-landscape.webp',
];
echo view('site/_top', $data);
echo view('site/_hero', $data);
?>
<main>
    <section class="ng-section">
        <div class="ng-wrap ng-grid-2">
            <div>
                <p class="ng-eyebrow">The project</p>
                <h2 class="ng-h2">Built for rental yield and land-value growth.</h2>
                <p>Nivara Grand is engineered for high rental yield and capital growth in Rajasthan's rapidly expanding NH-48 manufacturing belt.</p>
                <p>Choose turnkey 4-RK investor living across an optimised layout, or land-only plotting at the launch price — own now, build when you're ready.</p>
                <p>Strategically located in Keshwana-Rajput, Behror-Kotputli, connected directly to the Delhi–Jaipur Expressway and the upcoming Delhi–SNB RRTS transit corridor.</p>
                <p style="color:var(--ng-muted);font-size:13px">Yield and ROI figures are indicative, subject to lease structures, occupancy and market factors.</p>
            </div>
            <img class="ng-img" src="<?= base_url('assets/images/nivara-boulevard.webp') ?>" alt="Nivara Grand boulevard" loading="lazy">
        </div>
    </section>

    <section class="ng-section alt">
        <div class="ng-wrap">
            <div class="ng-grid-4">
                <div class="ng-stat"><b>100–186</b><span>Sq. yard plots</span></div>
                <div class="ng-stat"><b>₹15,950</b><span>Launch price / sq. yd.</span></div>
                <div class="ng-stat"><b>₹21,000</b><span>Standard / sq. yd.</span></div>
                <div class="ng-stat"><b>10%</b><span>Booking commitment</span></div>
            </div>
        </div>
    </section>

    <section class="ng-section">
        <div class="ng-wrap ng-grid-2">
            <div>
                <p class="ng-eyebrow">Specifications</p>
                <h2 class="ng-h2">Plots your way</h2>
                <ul class="ng-list">
                    <li><strong>Four scales:</strong> residential plots from 100 to 186 sq. yards, in a similar approx. 45:20 proportion.</li>
                    <li><strong>Land-only:</strong> available at launch price ₹15,950 / sq. yd. (standard ₹21,000 / sq. yd.).</li>
                    <li><strong>4 RK units:</strong> self-contained studios with a room (11' × 10'), private kitchen (5' × 5') and en-suite bathroom (5' × 4').</li>
                    <li><strong>Dedicated lobby:</strong> 6' wide central circulation lobby with direct staircase to upper floors.</li>
                    <li><strong>Easy payment plan:</strong> 10% on booking, then a structured milestone plan for the balance.</li>
                    <li><strong>Bank loans</strong> available from recognised financial institutions.</li>
                </ul>
            </div>
            <img class="ng-img" src="<?= base_url('assets/images/floorplan-blueprint-detailed.webp') ?>" alt="Detailed floor plan" loading="lazy">
        </div>
    </section>

    <section class="ng-section alt">
        <div class="ng-wrap ng-grid-2">
            <img class="ng-img" src="<?= base_url('assets/images/corridor-highway.webp') ?>" alt="NH-48 corridor" loading="lazy">
            <div>
                <p class="ng-eyebrow">Location</p>
                <h2 class="ng-h2">Growth on NH-48 &amp; the Delhi–Jaipur corridor</h2>
                <p>Industrial infrastructure is actively being expanded within Keshwana itself. More industry means more employment — and more demand for homes, rentals and services.</p>
                <ul class="ng-list">
                    <li><strong>Delhi</strong> — capital region hub</li>
                    <li><strong>Neemrana</strong> — Japanese industrial zone &amp; RIICO</li>
                    <li><strong>Behror</strong> — commercial &amp; regional logistics</li>
                    <li><strong>Keshwana-Rajput</strong> — industrial expansion zone, home of Nivara Grand</li>
                    <li><strong>Jaipur</strong> — capital of Rajasthan</li>
                </ul>
            </div>
        </div>
    </section>

    <section class="ng-section">
        <div class="ng-wrap" style="text-align:center">
            <p class="ng-eyebrow">Take the next step</p>
            <h2 class="ng-h2">Speak with our team about plots and a site visit.</h2>
            <p style="margin-bottom:28px">
                <a class="ng-btn" href="<?= site_url('contact') ?>">Enquire about plots &#8594;</a>
                <a class="ng-btn ghost" href="<?= base_url('assets/presentations/Nivara%20Grand.pdf') ?>" target="_blank" rel="noopener" style="margin-left:10px">Download brochure</a>
                <a class="ng-btn ghost" href="<?= site_url('login') ?>" style="margin-left:10px">Member login</a>
            </p>
        </div>
    </section>
</main>
<?= view('site/_bottom') ?>
