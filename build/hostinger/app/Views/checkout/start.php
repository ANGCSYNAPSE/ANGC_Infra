<?php
    $err = session()->getFlashdata('error');
    $old = fn($k, $d = '') => old($k) ?? $d;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= view('layouts/_favicon') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Start Your Investment | Nivara Grand</title>
<meta name="description" content="Begin your investment with ANGC Infra — enter a few details and complete your profile after payment.">
<style>
:root{--navy:#173e62;--navy-d:#0f2c47;--lime:#b6df00;--ink:#0f172a;--body:#475569;--muted:#64748b;--line:#e2e8f0;--soft:#f7f9fb}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--soft);color:var(--ink);line-height:1.6}
.top{background:var(--navy);color:#fff;padding:16px 20px}
.top .brand{max-width:960px;margin:0 auto;font-weight:700;letter-spacing:.02em}
.wrap{max-width:960px;margin:0 auto;padding:28px 20px 60px}
.grid{display:grid;grid-template-columns:1fr 1fr;gap:22px;align-items:start}
@media(max-width:820px){.grid{grid-template-columns:1fr}}
.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:24px;box-shadow:0 8px 26px rgba(15,44,71,.06)}
h1{font-size:1.5rem;font-weight:700;color:var(--navy);margin-bottom:6px}
.sub{color:var(--body);font-size:.94rem;margin-bottom:20px}
label{display:block;font-size:.76rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin:14px 0 6px}
input,select{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:9px;font-size:.98rem;font-family:inherit;background:#fff}
input:focus,select:focus{outline:none;border-color:var(--navy);box-shadow:0 0 0 3px rgba(23,62,98,.12)}
.row2{display:grid;grid-template-columns:1fr 1fr;gap:12px}
@media(max-width:520px){.row2{grid-template-columns:1fr}}
.hint{font-size:.78rem;color:var(--muted);margin-top:5px}
.btn{display:block;width:100%;margin-top:22px;background:var(--navy);color:#fff;border:none;border-radius:9px;
  padding:14px;font-size:.95rem;font-weight:700;cursor:pointer;transition:.2s}
.btn:hover{background:var(--navy-d)}
.err{background:#fdecf0;border:1px solid #f6c3cf;color:#b23a57;border-radius:9px;padding:12px 14px;font-size:.88rem;margin-bottom:16px}
.proj{border:1px solid var(--line);border-left:4px solid var(--lime);border-radius:10px;padding:16px;background:var(--soft);margin-bottom:16px}
.proj .n{font-weight:700;color:var(--navy);font-size:1.05rem}
.proj .l{font-size:.85rem;color:var(--muted)}
.proj .p{margin-top:8px;font-size:.9rem;color:var(--body)}
.steps{list-style:none;margin-top:6px}
.steps li{padding:9px 0 9px 26px;position:relative;font-size:.9rem;color:var(--body);border-bottom:1px dashed var(--line)}
.steps li:last-child{border-bottom:none}
.steps li::before{content:"✓";position:absolute;left:0;color:#2f7d32;font-weight:700}
.note{margin-top:14px;font-size:.8rem;color:var(--muted);line-height:1.7}
.login{margin-top:16px;font-size:.88rem;color:var(--body);text-align:center}
.login a{color:#2f7db8;font-weight:600;text-decoration:none}
</style>
</head>
<body>
<div class="top"><div class="brand">Nivara Grand</div></div>

<div class="wrap">
  <div class="grid">
    <!-- Form -->
    <div class="card">
      <h1>Start your investment</h1>
      <p class="sub">Just a few details to begin. You'll complete your full profile after payment.</p>

      <?php if ($err): ?><div class="err"><?= esc($err) ?></div><?php endif; ?>

      <form method="post" action="<?= site_url('buy/begin') ?>">
        <?= csrf_field() ?>

        <?php if ($selected): ?>
          <div class="proj">
            <div class="n"><?= esc($selected['project_name']) ?></div>
            <div class="l"><?= esc(trim(($selected['city'] ?? '') . (!empty($selected['state']) ? ', ' . $selected['state'] : ''))) ?></div>
          </div>
          <input type="hidden" name="project_id" value="<?= (int) $selected['id'] ?>">
        <?php else: ?>
          <label for="project_id">Project</label>
          <select name="project_id" id="project_id" required>
            <option value="">— Select a project —</option>
            <?php foreach ($projects as $p): ?>
              <option value="<?= (int) $p['id'] ?>" <?= ((string) $old('project_id') === (string) $p['id']) ? 'selected' : '' ?>>
                <?= esc($p['project_name']) ?><?= !empty($p['city']) ? ' — ' . esc($p['city']) : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
        <?php endif; ?>

        <div class="row2">
          <div>
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" value="<?= esc($old('first_name')) ?>" required autocomplete="given-name">
          </div>
          <div>
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="<?= esc($old('last_name')) ?>" autocomplete="family-name">
          </div>
        </div>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="<?= esc($old('email')) ?>" required autocomplete="email">

        <label for="mobile">Mobile Number</label>
        <input type="tel" id="mobile" name="mobile" value="<?= esc($old('mobile')) ?>" required inputmode="numeric" autocomplete="tel" placeholder="10-digit mobile">

        <label for="sponsor">Referral Code</label>
        <input type="text" id="sponsor" name="sponsor" value="<?= esc($old('sponsor', $ref)) ?>" required placeholder="Your referrer's code">
        <div class="hint">A referral is required to invest. Ask the person who introduced you for their code.</div>

        <button type="submit" class="btn">Continue to Payment →</button>
      </form>

      <div class="login">Already have an account? <a href="<?= site_url('login') ?>">Log in</a></div>
    </div>

    <!-- What happens next -->
    <div class="card">
      <h1 style="font-size:1.15rem">How it works</h1>
      <ul class="steps">
        <li>Enter your name, email, mobile and referral code</li>
        <li>Choose your units (or plot) and pay</li>
        <li>Complete your profile — PAN, Aadhaar, bank and KYC</li>
        <li>Your account is activated after verification</li>
      </ul>
      <p class="note">
        We'll email and SMS you a secure link to finish your profile. Withdrawals,
        credit notes and refunds stay locked until your KYC is complete — buying
        early unlocks nothing else on your account.
      </p>
    </div>
  </div>
</div>
</body>
</html>
