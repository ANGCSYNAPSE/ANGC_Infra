<?php
$data = [
    'pageTitle' => 'Cancellation Policy',
    'metaDesc'  => 'Cancellation policy for plot bookings with ANGC Infra — Nivara Grand.',
    'active'    => '',
    'heroEyebrow' => 'Policy',
    'heroTitle'   => 'Cancellation Policy',
];
echo view('site/_top', $data);
echo view('site/_hero', $data);
?>
<main>
    <section class="ng-section">
        <div class="ng-wrap-narrow ng-prose">
            

                                    <p>We do not offer cancellation of bookings at present.</p><br>
                                    <p>We will update this policy in near future as per our business goals.</p><br>
                                

                                    

                                    
                                
                            
                        

                    
                
            
<div class="ng-callout"><p>See also our <a href="<?= site_url('refund') ?>">Refund / Return Policy</a> and <a href="<?= site_url('tnc') ?>">Terms &amp; Conditions</a>.</p></div>
        </div>
    </section>
</main>
<?= view('site/_bottom') ?>
