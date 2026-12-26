<?php
/**
 * Personalised cancellation & refund document pack (rendered to PDF via Dompdf).
 * Injected data is shown bold+underlined; blanks the applicant fills by hand
 * are shown as underscores. Faithful to the company's printed pack.
 */
$fmt  = fn($n) => 'Rs. ' . number_format((float) $n, 2) . '/-';
$fill = fn($v) => ($v !== '' && $v !== null) ? '<b><u>&nbsp;' . esc($v) . '&nbsp;</u></b>' : '<span class="bl"></span>';
$blank = '<span class="bl"></span>';
$COMPANY = 'M/s ANGC Infra';
$COMPADDR = 'Plot No. 70, First Floor, Udyog Vihar Phase-6, Sector-37, Gurugram – 122001, Haryana, India.';
?>
<style>
  * { font-family: "DejaVu Sans", sans-serif; }
  body { font-size: 11px; color: #111; line-height: 1.5; margin: 0; }
  .page { page-break-before: always; padding: 4px 2px; }
  .page:first-child { page-break-before: avoid; }
  .eyebrow { font-size: 9px; letter-spacing: 3px; text-align: center; color: #555; }
  h1 { font-size: 16px; text-align: center; margin: 2px 0 4px; }
  h2 { font-size: 14px; text-align: center; margin: 2px 0 6px; }
  .rule { border-bottom: 2px solid #111; margin: 4px 0 12px; }
  .note { font-style: italic; text-align: center; font-size: 10px; color: #444; margin-bottom: 12px; }
  p { margin: 8px 0; text-align: justify; }
  .bl { display: inline-block; border-bottom: 1px solid #333; min-width: 120px; height: 11px; }
  .bl.sm { min-width: 60px; } .bl.lg { min-width: 260px; } .bl.xl { min-width: 340px; }
  table { border-collapse: collapse; width: 100%; margin: 6px 0; }
  table.grid th, table.grid td { border: 1px solid #444; padding: 5px 6px; font-size: 10px; vertical-align: top; }
  table.grid th { background: #f0f0f0; text-align: left; }
  .r { text-align: right; } .c { text-align: center; }
  ol.docs > li { margin: 5px 0; } ol { margin: 4px 0; padding-left: 20px; }
  .sig { margin-top: 34px; } .sig .line { border-top: 1px solid #333; width: 240px; }
  .small { font-size: 10px; color: #444; }
  .kv { margin: 3px 0; }
  .box { border: 1px solid #444; padding: 8px; }
</style>

<!-- ══════════════ COVER — DOCUMENTS REQUIRED ══════════════ -->
<div class="page">
  <div style="text-align:center;font-weight:bold;font-size:13px;">ANGCINFRA</div>
  <div class="small c">Project: <?= esc($projectName) ?> • Village Jainpurwas, Tehsil Behror, Distt. Kotputli-Behror, Rajasthan (NH-48)</div>
  <h2 style="margin-top:10px;">DOCUMENTS REQUIRED FOR CANCELLATION OF UNIT</h2>
  <div class="rule"></div>
  <div class="box small" style="margin-bottom:10px;background:#f7f7f7;">
    Prepared for: <b><?= esc($applicantName) ?></b> &nbsp;•&nbsp; Registration No.: <b><?= esc($regNo) ?></b>
    &nbsp;•&nbsp; Date: <b><?= esc($genDate) ?></b><?php if (!empty($refundCode)): ?> &nbsp;•&nbsp; Refund Ref.: <b><?= esc($refundCode) ?></b><?php endif; ?>
  </div>
  <table class="grid">
    <thead><tr><th style="width:26px;">S.No.</th><th style="width:170px;">Document</th><th>Description / Requirement</th></tr></thead>
    <tbody>
      <tr><td class="c">1</td><td>Cancellation Application</td><td>Written application requesting cancellation (Annexure A — pre-filled).</td></tr>
      <tr><td class="c">2</td><td>Affidavit</td><td>On a Rs. 100/- stamp paper in your name, from a court nearest your residence, duly notarized (Annexure B — pre-filled).</td></tr>
      <tr><td class="c">3</td><td>Full &amp; Final Settlement Letter</td><td>On a Rs. 100/- stamp paper in your name (Annexure C — pre-filled).</td></tr>
      <tr><td class="c">4</td><td>Bank Verification</td><td>Signature, photograph &amp; address verification from your bank (Annexure D — pre-filled).</td></tr>
      <tr><td class="c">5</td><td>Original Documents</td><td>Original receipt(s), application form and all other documents issued/received.</td></tr>
      <tr><td class="c">6</td><td>Payment Details Sheet</td><td>Transaction-wise statement of all payments (Annexure E — pre-filled).</td></tr>
      <tr><td class="c">7</td><td>Refund Details Sheet</td><td>Transaction-wise statement of refunds received (Annexure F — to complete on receipt).</td></tr>
      <tr><td class="c">8</td><td>Bank Statement</td><td>Statement of the bank account from which payments were made, evidencing the transactions in Annexure E.</td></tr>
    </tbody>
  </table>
  <p class="small"><b>KYC Enclosures (with the Affidavit):</b> self-attested &amp; notarized copies of PAN / Form 60, Identity Proof and Residence Proof (Driver's Licence / Aadhaar / Passport / Voter ID / Ration Card — any one for each). PAN is NOT accepted as Identity Proof; Identity and Residence proofs must be two different documents. Every applicant (Primary, Second and all Co-Applicants) must furnish all documents.</p>
</div>

<!-- ══════════════ ANNEXURE A ══════════════ -->
<div class="page">
  <div class="eyebrow">ANNEXURE A</div>
  <h2>CANCELLATION APPLICATION</h2>
  <div class="rule"></div>
  <p style="margin-bottom:2px;">To,<br><b><?= esc($COMPANY) ?></b><br><?= esc($COMPADDR) ?></p>
  <p class="r">Date: <?= $fill($genDate) ?></p>
  <p><b>Subject:</b> Cancellation of my Registration No. <?= $fill($regNo) ?> at <b><?= esc($projectName) ?></b></p>
  <p>Dear Sir,</p>
  <p>This has reference to my/our application for purchase of Unit/s in <b><?= esc($projectName) ?></b>, a project of ANGC Infra situated at Village Jainpurwas, Tehsil Behror, District Kotputli-Behror, Rajasthan, along with a total payment of <?= $fill($fmt($totalPaid)) ?> (Rupees <?= $fill($totalPaidWords) ?>), made through Payment Gateway / UPI / Bank Transfer. The complete transaction-wise details of all payments made by me/us are set out in the Payment Details Sheet enclosed herewith as Annexure E.</p>
  <p>In this connection, I wish to state that due to some unavoidable circumstances I wish to cancel my application. I/We therefore request you to cancel my/our application/registration and refund the amount paid by me/us as aforesaid.</p>
  <p>I hereby relinquish all my rights, title and interest whatsoever in my aforesaid application/registration. I shall have no charge, lien or claim against my application/registration, or for interest or for damages whatsoever, against the company, and my/our account shall stand fully and finally settled.</p>
  <p>I hereby affirm that I have not represented to anybody as having any firm booking against the aforesaid registration/application, have not otherwise created any charge or any third-party interest upon the aforesaid application/registration, and undertake to keep the company saved, harmless and indemnified against all losses, costs and damages.</p>
  <p>You are therefore requested to kindly cancel my registration/application and return the amount paid to you, a sum of <?= $fill($fmt($finalRefund)) ?> (Rupees <?= $fill($finalRefundWords) ?>), as full and final settlement.</p>
  <p>The refund may be made through Bank Transfer / UPI to my/our bank account, in one or more instalments. All refund transactions shall be recorded and acknowledged in the Refund Details Sheet (Annexure F).</p>
  <p>Thanking you,<br>Yours faithfully,</p>
  <div class="sig"><div class="line"></div><div>(<b><?= esc($applicantName) ?></b> — Signature of Applicant)</div></div>
  <p class="small" style="margin-top:22px;"><b>Enclosures:</b> 1. Payment Details Sheet (Annexure E). 2. Original receipt(s) / payment confirmation(s), if any. 3. Bank statement evidencing the debits towards the above payments.</p>
</div>

<!-- ══════════════ ANNEXURE B — AFFIDAVIT ══════════════ -->
<div class="page">
  <div class="eyebrow">ANNEXURE B</div>
  <h2>AFFIDAVIT</h2>
  <div class="rule"></div>
  <div class="note">(To be executed on a Rs. 100/- stamp paper issued in the name of the customer, from a court nearest to the customer's residence, and duly notarized)</div>
  <p>I, <?= $fill($applicantName) ?>, S/D/W of <?= $blank ?>, R/o <?= $fill($address) ?>, (hereinafter referred to as the &ldquo;Deponent&rdquo;) do hereby solemnly affirm and declare as under:</p>
  <ol>
    <li>I hold a provisional registration with the company for Unit/s in the <b><?= esc($projectName) ?></b>, vide Registration No. <?= $fill($regNo) ?> dated <?= $blank ?>. Due to some unavoidable circumstances, I wish to cancel the same and request the company to process the refund at the earliest. I hereby surrender all my rights under the above provisional registration and agree to the company's policy for deductions applicable while processing the cancellation.</li>
    <li>I hereby request the company to process the cancellation of the above and to refund the amount payable to me net of the deductions applicable under the company's cancellation policy, namely the administrative / cancellation charges and the non-refundable commission already disbursed on this registration, and I undertake that I have no objection to any of the above.</li>
    <li>That I am a resident of <?= $fill($address) ?>, and proof of residence is enclosed herewith.</li>
    <li>That I am regularly assessed to Income Tax and my Permanent Account Number (PAN) is <?= $fill($pan) ?> (a copy of the PAN Card is enclosed herewith) / I am not assessed to tax and a declaration in Form No. 60 is enclosed herewith. (Strike out whichever is not applicable.)</li>
    <li>That I applied for registration for purchase of Unit/s with <?= esc($COMPANY) ?> in future projects likely to come up on NH-48, Rajasthan, and paid a sum of <?= $fill($fmt($totalPaid)) ?> (Rupees <?= $fill($totalPaidWords) ?>).</li>
    <li>That I have, of my own consent and free will, cancelled the aforesaid application/registration for purchase of Unit/s.</li>
    <li>That upon my request, <?= esc($COMPANY) ?> has returned a sum of <?= $fill($fmt($finalRefund)) ?> to me on account of the cancellation of my registration for Unit/s, in one or more instalments, vide Bank Transfer / UPI, and I acknowledge receipt of the said sum in full. The transaction-wise details of all refund payments received by me are set out in the Refund Details Sheet enclosed herewith as Annexure F, in full satisfaction of all claims whatsoever against the aforesaid registration/application.</li>
    <li>I further state that I shall not claim any damages, direct or indirect, whatsoever on account of the above-said cancellation against <?= esc($COMPANY) ?>, and I indemnify the company against any loss, claim and damages whatsoever on account of my/our cancellation of the registration.</li>
  </ol>
  <p style="margin-top:14px;"><b>VERIFICATION</b></p>
  <p>Verified at <?= $blank ?> on this <?= $blank ?> day of <?= $blank ?>, 2026, that the contents of paragraphs 1 to 8 of the above affidavit are true to the best of my knowledge and record. No part of it is false and nothing material has been concealed therein.</p>
  <div class="sig"><div class="line"></div><div><b>DEPONENT</b> (<?= esc($applicantName) ?>)</div></div>
  <table class="grid" style="margin-top:20px;">
    <tr><th>WITNESS 1</th><th>WITNESS 2</th></tr>
    <tr>
      <td>Name: <span class="bl"></span><br>S/D/W of: <span class="bl sm"></span><br>Address: <span class="bl"></span><br><br>Contact No.: <span class="bl sm"></span><br><br>Signature: <span class="bl sm"></span></td>
      <td>Name: <span class="bl"></span><br>S/D/W of: <span class="bl sm"></span><br>Address: <span class="bl"></span><br><br>Contact No.: <span class="bl sm"></span><br><br>Signature: <span class="bl sm"></span></td>
    </tr>
  </table>
</div>

<!-- ══════════════ ANNEXURE C — FULL & FINAL SETTLEMENT ══════════════ -->
<div class="page">
  <div class="eyebrow">ANNEXURE C</div>
  <h2>FULL &amp; FINAL SETTLEMENT LETTER</h2>
  <div class="rule"></div>
  <div class="note">(To be executed on a Rs. 100/- stamp paper issued in the name of the customer, from a court nearest to the customer's residence)</div>
  <p>From:<br>Name: <?= $fill($applicantName) ?><br>Address: <?= $fill($address) ?></p>
  <p>To,<br><b><?= esc($COMPANY) ?></b><br><?= esc($COMPADDR) ?></p>
  <p class="r">Date: <?= $fill($genDate) ?></p>
  <p><b>Subject:</b> Full &amp; Final Settlement for Registration No. <?= $fill($regNo) ?></p>
  <p>Dear Sir,</p>
  <p>I, <?= $fill($applicantName) ?>, S/o <?= $blank ?>, R/o <?= $fill($address) ?>, bearing Income Tax PAN No. <?= $fill($pan) ?>, hereby acknowledge receipt of, and agree to, a sum of <?= $fill($fmt($finalRefund)) ?> from ANGC Infra towards the Full &amp; Final Settlement in response to my cancellation request dated <?= $fill($genDate) ?>, against my provisional registration for Unit/s in their upcoming project &ldquo;<?= esc($projectName) ?>&rdquo; at NH-48, Village Jainpurwas, Kotputli-Behror, Rajasthan, vide Provisional Registration No. <?= $fill($regNo) ?>.</p>
  <p><b>Payment Details.</b> All payments against the above registration, aggregating to <?= $fill($fmt($totalPaid)) ?> (Rupees <?= $fill($totalPaidWords) ?>), were made by me/us through Payment Gateway / UPI / Bank Transfer. The complete transaction-wise details are set out in the Payment Details Sheet enclosed herewith as Annexure E, which shall form an integral part of this letter.</p>
  <p><b>Settlement Computation.</b> The net amount refundable has been arrived at after applying the deductions payable under the company's cancellation policy, as set out below:</p>
  <table class="grid" style="width:88%;">
    <tbody>
      <tr><td>Total Amount Paid (as per Annexure E)</td><td class="r"><?= $fmt($totalPaid) ?></td></tr>
      <tr><td>Less: Administrative / Cancellation Charges</td><td class="r">(-) <?= $fmt($adminCharge) ?></td></tr>
      <tr><td>Less: Non-refundable Commission (already disbursed on this registration)</td><td class="r">(-) <?= $fmt($commissionLien) ?></td></tr>
      <tr><td><b>Net Amount Refundable</b></td><td class="r"><b><?= $fmt($finalRefund) ?></b></td></tr>
    </tbody>
  </table>
  <p><b>Refund / Settlement Details.</b> The settlement amount of <?= $fill($fmt($finalRefund)) ?> (Rupees <?= $fill($finalRefundWords) ?>) has been received by me/us vide Bank Transfer / UPI, in one or more instalments, credited to my/our bank account no. <?= $fill($bankAcctNo) ?> with <?= $fill($bankName) ?> bank. The transaction-wise details of all refund payments received are set out in the Refund Details Sheet enclosed herewith as Annexure F, which shall form an integral part of this letter. I/We confirm that no further amount remains due or payable by the company.</p>
  <p>Thanking you,<br>Yours faithfully,</p>
  <div class="sig"><div class="line"></div><div>(<b><?= esc($applicantName) ?></b> — Signature of Applicant)</div></div>
</div>

<!-- ══════════════ ANNEXURE D — BANK VERIFICATION ══════════════ -->
<div class="page">
  <div class="eyebrow">ANNEXURE D</div>
  <h2>BANK VERIFICATION LETTER</h2>
  <div class="rule"></div>
  <div class="note">(Verification of photograph, address and signature — company's prescribed format)</div>
  <p>From:<br>Name: <?= $fill($applicantName) ?><br>Address: <?= $fill($address) ?></p>
  <p class="r">Date: <?= $fill($genDate) ?></p>
  <p>To,<br>The Branch Manager,<br>Bank Name: <?= $fill($bankName) ?><br>Branch Address &amp; City – PIN: <?= $blank ?></p>
  <p>Respected Sir,</p>
  <p><b>Subject:</b> Request to verify my photograph, address and signature</p>
  <p>I hold a savings account with your branch, the details of which are given below:</p>
  <div class="kv">Account Number: <?= $fill($bankAcctNo) ?></div>
  <div class="kv">Account Name: <?= $fill($bankAcctName ?: $applicantName) ?></div>
  <div class="kv">IFSC: <?= $fill(strtoupper($bankIfsc)) ?></div>
  <div class="kv">Income Tax PAN: <?= $fill($pan) ?></div>
  <div class="kv">Account Address (with PIN): <?= $fill($address) ?></div>
  <p>I request you to kindly attest my photograph and signature below:</p>
  <table class="grid"><tr><th class="c" style="width:50%;">Photograph</th><th class="c">Signature</th></tr><tr><td style="height:110px;"></td><td></td></tr></table>
  <p>I thank you in anticipation of your co-operation.</p>
  <p>Yours sincerely,</p>
  <div class="sig"><div class="line"></div><div>(<b><?= esc($applicantName) ?></b> — Signature of Account Holder)</div></div>
  <div class="rule" style="margin-top:22px;"></div>
  <p class="small"><b>For Bank Use:</b> Verified the photograph, signature and address of the above account holder.<br>Name &amp; Designation of Bank Official: <span class="bl lg"></span><br>Signature &amp; Bank Seal: <span class="bl lg"></span> &nbsp; Date: <span class="bl sm"></span></p>
</div>

<!-- ══════════════ ANNEXURE E — PAYMENT DETAILS SHEET ══════════════ -->
<div class="page">
  <div class="eyebrow">ANNEXURE E</div>
  <h2>PAYMENT DETAILS SHEET</h2>
  <div class="rule"></div>
  <div class="note">(Transaction-wise statement of all payments made by the customer through Payment Gateway / UPI / Bank Transfer)</div>
  <div class="kv">Applicant Name(s): <?= $fill($applicantName) ?></div>
  <div class="kv">Registration No.: <?= $fill($regNo) ?></div>
  <div class="kv">Project: <b><?= esc($projectName) ?></b> — ANGC Infra</div>
  <table class="grid">
    <thead><tr><th style="width:26px;">S.No.</th><th style="width:70px;">Date</th><th style="width:120px;">Payment Mode</th><th>Transaction / UTR / UPI Ref. No.</th><th class="r" style="width:90px;">Amount (Rs.)</th></tr></thead>
    <tbody>
    <?php $rowsShown = 0; foreach (($payments ?? []) as $p): $rowsShown++; ?>
      <tr>
        <td class="c"><?= (int) $p['sno'] ?></td>
        <td><?= esc($p['date']) ?></td>
        <td><?= esc($p['mode']) ?></td>
        <td><?= esc($p['txn']) ?></td>
        <td class="r"><?= number_format((float) $p['amount'], 2) ?></td>
      </tr>
    <?php endforeach; ?>
    <?php for ($i = $rowsShown; $i < max(8, $rowsShown); $i++): ?>
      <tr><td class="c"><?= $i + 1 ?></td><td></td><td></td><td></td><td></td></tr>
    <?php endfor; ?>
      <tr><td colspan="4" class="r"><b>Total Amount Paid (Rs.)</b></td><td class="r"><b><?= number_format((float) $totalPaid, 2) ?></b></td></tr>
    </tbody>
  </table>
  <p class="small"><i>Note: Under &ldquo;Payment Mode&rdquo;, mention Payment Gateway / UPI / Bank Transfer (NEFT / RTGS / IMPS), as applicable. Please enclose the corresponding payment confirmation(s) and highlight the transactions in the enclosed bank statement.</i></p>
  <p>I/We hereby declare that the details furnished above are true and complete, and that no payment other than those listed above has been made by me/us against the aforesaid registration.</p>
  <div class="sig"><div class="line"></div><div>(<b><?= esc($applicantName) ?></b> — Signature of Applicant)</div></div>
  <p class="small">Date: <?= $fill($genDate) ?></p>
</div>

<!-- ══════════════ ANNEXURE F — REFUND DETAILS SHEET ══════════════ -->
<div class="page">
  <div class="eyebrow">ANNEXURE F</div>
  <h2>REFUND DETAILS SHEET</h2>
  <div class="rule"></div>
  <div class="note">(Transaction-wise statement of all refund payments received by the customer from the company — to be completed on receipt of the refund)</div>
  <div class="kv">Applicant Name(s): <?= $fill($applicantName) ?></div>
  <div class="kv">Registration No.: <?= $fill($regNo) ?></div>
  <div class="kv">Project: <b><?= esc($projectName) ?></b> — ANGC Infra</div>
  <table class="grid">
    <thead><tr><th style="width:26px;">S.No.</th><th style="width:70px;">Date</th><th style="width:120px;">Payment Mode</th><th>Transaction / UTR / UPI Ref. No.</th><th class="r" style="width:90px;">Amount (Rs.)</th></tr></thead>
    <tbody>
      <?php for ($i = 0; $i < 8; $i++): ?><tr><td class="c"><?= $i + 1 ?></td><td></td><td></td><td></td><td></td></tr><?php endfor; ?>
      <tr><td colspan="4" class="r"><b>Total Refund Received (Rs.)</b></td><td></td></tr>
    </tbody>
  </table>
  <p class="small"><i>Note: Under &ldquo;Payment Mode&rdquo;, mention UPI / Bank Transfer (NEFT / RTGS / IMPS). Where the refund is made in parts, each instalment must be listed as a separate transaction. Expected settlement amount: <b><?= $fmt($finalRefund) ?></b>.</i></p>
  <p>I/We hereby acknowledge and confirm receipt of each of the refund transactions listed above, aggregating to the total stated above, in full and final settlement, and declare that no further amount remains due or payable by the company against the aforesaid registration.</p>
  <div class="sig"><div class="line"></div><div>(<b><?= esc($applicantName) ?></b> — Signature of Applicant)</div></div>
  <p class="small">Date: <span class="bl sm"></span></p>
</div>
