<?php
$data = [
    'pageTitle' => 'Projects',
    'metaDesc'  => 'Nivara Grand — residential plots from 100 to 186 sq. yards in Keshwana-Rajput, Behror-Kotputli, Rajasthan, on the NH-48 corridor.',
    'active'    => 'projects',
    'heroEyebrow' => 'Our projects',
    'heroTitle'   => 'Nivara Grand',
    'heroLead'    => 'Residential plots from 100 to 186 sq. yards in Keshwana-Rajput, on the Delhi–Jaipur NH-48 economic corridor.',
    'heroImage'   => 'assets/images/nivara-boulevard.webp',
];
echo view('site/_top', $data);
echo view('site/_hero', $data);
?>
<main>
    <section class="ng-section">
        <div class="ng-wrap ng-grid-2">
            <div>
                <p class="ng-eyebrow">Project 01 · Flagship</p>
                <h2 class="ng-h2">Own now. Build when you're ready.</h2>
                <p>Nivara Grand is engineered for rental yield and capital growth in Rajasthan's expanding NH-48 manufacturing belt. Choose land-only plotting, or a turnkey investor-living format on the same plot.</p>
                <p>Located in Keshwana-Rajput, Behror-Kotputli, connected to the Delhi–Jaipur Expressway and the upcoming Delhi–SNB RRTS transit corridor.</p>
                <p style="margin-top:26px">
                    <a class="ng-btn" href="<?= site_url('nivara-grand') ?>">Project details &#8594;</a>
                    <a class="ng-btn ghost" href="<?= base_url('assets/presentations/Nivara%20Grand.pdf') ?>" target="_blank" rel="noopener" style="margin-left:10px">Brochure (PDF)</a>
                </p>
            </div>
            <img class="ng-img" src="<?= base_url('assets/images/nivara-aerial-drone.webp') ?>" alt="Nivara Grand aerial view" loading="lazy">
        </div>
    </section>

    <section class="ng-section alt">
        <div class="ng-wrap">
            <div class="ng-grid-4">
                <div class="ng-stat"><b>100–186</b><span>Sq. yard plots</span></div>
                <div class="ng-stat"><b>₹15,950</b><span>Launch price / sq. yd.*</span></div>
                <div class="ng-stat"><b>10%</b><span>On booking</span></div>
                <div class="ng-stat"><b>NH-48</b><span>Growth corridor</span></div>
            </div>
            <p style="margin-top:22px;color:var(--ng-muted);font-size:13px">*Launch pricing; standard rate ₹21,000 / sq. yd. Availability and rates are confirmed at the time of booking.</p>
        </div>
    </section>

    <section class="ng-section">
        <div class="ng-wrap">
            <p class="ng-eyebrow">Plot scales</p>
            <h2 class="ng-h2">Four sizes, one proportion.</h2>
            <div class="ng-grid-4" style="margin-top:30px">
                <?php foreach ([['100', "20' × 45' approx.", 'Flagship 4-RK layout footprint'], ['120', 'Approx. 45:20', 'Expanded living & rental scale'], ['160', 'Approx. 45:20', 'Substantial multi-unit volume'], ['186', 'Approx. 45:20', 'Maximised plot dimension']] as [$sz, $dim, $note]): ?>
                    <div class="ng-card"><div class="num"><?= $sz ?></div><h3>Sq. yards</h3><p><?= esc($dim) ?><br><?= esc($note) ?></p></div>
                <?php endforeach ?>
            </div>
        </div>
    </section>

    <section class="ng-section alt">
        <div class="ng-wrap ng-grid-2">
            <img class="ng-img" src="<?= base_url('assets/images/plot-sizes-scales.webp') ?>" alt="Plot sizes and scales" loading="lazy">
            <div>
                <p class="ng-eyebrow">Highlights</p>
                <h2 class="ng-h2">What you get</h2>
                <ul class="ng-list">
                    <li>Land-only plots at launch price, or a turnkey 4-RK investor-living format.</li>
                    <li>Easy payment plan: start with 10% on booking and structure the balance.</li>
                    <li>Bank loans available from recognised financial institutions.</li>
                    <li>Registration in the buyer's name once full payment is complete.</li>
                    <li>Timely delivery and trusted execution with on-ground transparency.</li>
                </ul>
                <p style="margin-top:26px"><a class="ng-btn" href="<?= site_url('contact') ?>">Enquire about plots &#8594;</a></p>
            </div>
        </div>
    </section>

    <section class="ng-section">
        <div class="ng-wrap">
            <p class="ng-eyebrow">On the horizon</p>
            <h2 class="ng-h2">More corridors, more projects.</h2>
            <div class="ng-grid-3" style="margin-top:30px">
                <div class="ng-card"><div class="num">02</div><h3>Delhi–Jaipur Corridor · Phase II</h3><p>In planning. Strategic land-bank acquisition is underway; details follow regulatory clearance.</p></div>
                <div class="ng-card"><div class="num">03</div><h3>NCR Industrial Belt</h3><p>In the pipeline. A next-generation rental housing format for emerging manufacturing clusters.</p></div>
            </div>
        </div>
    </section>
</main>
<?= view('site/_bottom') ?>
