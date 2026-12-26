<?php
    $err = session()->getFlashdata('error');
    $ok  = session()->getFlashdata('success');
    $v   = (int) ($user['verified'] ?? 0);
    // 0 = profile incomplete · 11 = payment submitted, under review · 3 = verified
    $statusMap = [
        0  => ['Profile incomplete',            'warn'],
        11 => ['Payment submitted — under review', 'info'],
        2  => ['Payment pending',               'warn'],
        3  => ['Verified',                      'done'],
    ];
    [$statusLabel, $statusTone] = $statusMap[$v] ?? ['In progress', 'info'];
    $identityDone = $hasPan && $hasAadhaar;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= view('layouts/_favicon') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Finish Your Account | Nivara Grand</title>
<style>
:root{--navy:#173e62;--navy-d:#0f2c47;--ink:#0f172a;--body:#475569;--muted:#64748b;--line:#e2e8f0;--soft:#f7f9fb;--ok:#1f7a64;--warn:#8a6414}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--soft);color:var(--ink);line-height:1.6}
.top{background:var(--navy);color:#fff;padding:16px 20px}
.top .in{max-width:720px;margin:0 auto;display:flex;justify-content:space-between;align-items:center}
.top .brand{font-weight:700}
.top a{color:#cfe0ee;text-decoration:none;font-size:.85rem}
.wrap{max-width:720px;margin:0 auto;padding:30px 20px 60px}
h1{font-size:1.45rem;font-weight:700;color:var(--navy)}
.sub{color:var(--body);font-size:.94rem;margin:4px 0 20px}
.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:22px;margin-bottom:16px;box-shadow:0 8px 26px rgba(15,44,71,.05)}
.step{display:flex;gap:14px;align-items:flex-start}
.dot{flex:0 0 auto;width:28px;height:28px;border-radius:50%;display:grid;place-items:center;font-size:.82rem;font-weight:700}
.dot.done{background:rgba(22,101,52,.12);color:var(--ok)}
.dot.todo{background:rgba(23,62,98,.1);color:var(--navy)}
.step h2{font-size:1.02rem;font-weight:700;color:var(--ink);margin-bottom:2px}
.step p{font-size:.88rem;color:var(--body)}
.pill{display:inline-block;font-size:.68rem;font-weight:700;letter-spacing:.05em;text-transform:uppercase;padding:3px 10px;border-radius:100px;margin-left:8px}
.pill.done{background:rgba(22,101,52,.12);color:var(--ok)}
.pill.warn{background:rgba(146,64,14,.12);color:var(--warn)}
.pill.info{background:rgba(23,62,98,.1);color:var(--navy)}
label{display:block;font-size:.74rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin:12px 0 6px}
input{width:100%;padding:11px 13px;border:1px solid var(--line);border-radius:9px;font-size:.96rem;font-family:inherit}
input:focus{outline:none;border-color:var(--navy);box-shadow:0 0 0 3px rgba(23,62,98,.12)}
.hint{font-size:.78rem;color:var(--muted);margin-top:5px}
.btn{display:inline-block;background:var(--navy);color:#fff;border:none;border-radius:9px;padding:12px 22px;
  font-size:.9rem;font-weight:700;cursor:pointer;text-decoration:none;margin-top:14px}
.btn:hover{background:var(--navy-d);color:#fff}
.btn.alt{background:#eef2f6;color:var(--navy)}
.msg{border-radius:9px;padding:12px 14px;font-size:.88rem;margin-bottom:16px}
.msg.err{background:#fdecf0;border:1px solid #f6c3cf;color:#b23a57}
.msg.ok{background:#e7f6f1;border:1px solid #bfe6da;color:#1f7a64}
.note{font-size:.8rem;color:var(--muted);line-height:1.7;margin-top:6px}
</style>
</head>
<body>
<div class="top"><div class="in"><span class="brand">Nivara Grand</span><a href="<?= site_url('dashboard') ?>">Go to dashboard →</a></div></div>

<div class="wrap">
  <h1>Finish setting up your account</h1>
  <p class="sub">
    Your purchase is recorded. Complete these steps to activate withdrawals, credit notes and refunds.
    <span class="pill <?= $statusTone ?>"><?= esc($statusLabel) ?></span>
  </p>

  <?php if ($err): ?><div class="msg err"><?= esc($err) ?></div><?php endif; ?>
  <?php if ($ok):  ?><div class="msg ok"><?= esc($ok) ?></div><?php endif; ?>

  <!-- Step 1 — password -->
  <div class="card">
    <div class="step">
      <div class="dot <?= $passwordSet ? 'done' : 'todo' ?>"><?= $passwordSet ? '✓' : '1' ?></div>
      <div style="flex:1">
        <h2>Set your password</h2>
        <p>You signed up without one. Choose a password so you can log in normally from now on.</p>

        <?php if ($passwordSet): ?>
          <p class="note">✓ Password saved — you can now sign in with <strong><?= esc($user['email']) ?></strong>.</p>
        <?php elseif ($canSetPass): ?>
          <form method="post" action="<?= site_url('complete-profile/password') ?>">
            <?= csrf_field() ?>
            <label for="password">New Password</label>
            <input type="password" id="password" name="password" required autocomplete="new-password">
            <div class="hint">Minimum 8 characters, with an uppercase and lowercase letter, a number and a special character (!@#$%^&amp;*).</div>
            <label for="password_confirm">Confirm Password</label>
            <input type="password" id="password_confirm" name="password_confirm" required autocomplete="new-password">
            <button type="submit" class="btn">Save password</button>
          </form>
        <?php else: ?>
          <p class="note">Use <a href="<?= site_url('forgot-password') ?>">forgot password</a> to change it.</p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Step 2 — identity -->
  <div class="card">
    <div class="step">
      <div class="dot <?= $identityDone ? 'done' : 'todo' ?>"><?= $identityDone ? '✓' : '2' ?></div>
      <div style="flex:1">
        <h2>Identity details
          <span class="pill <?= $identityDone ? 'done' : 'warn' ?>"><?= $identityDone ? 'Complete' : 'Pending' ?></span>
        </h2>
        <p>
          PAN <?= $hasPan ? '✓' : '—' ?> &nbsp;·&nbsp; Aadhaar <?= $hasAadhaar ? '✓' : '—' ?>
          &nbsp;·&nbsp; address and date of birth.
        </p>
        <a class="btn <?= $identityDone ? 'alt' : '' ?>" href="<?= site_url('profile') ?>">
          <?= $identityDone ? 'Review details' : 'Add identity details' ?>
        </a>
      </div>
    </div>
  </div>

  <!-- Step 3 — bank -->
  <div class="card">
    <div class="step">
      <div class="dot <?= $hasBank ? 'done' : 'todo' ?>"><?= $hasBank ? '✓' : '3' ?></div>
      <div style="flex:1">
        <h2>Bank account
          <span class="pill <?= $hasBank ? 'done' : 'warn' ?>"><?= $hasBank ? (($bankVerified ?? false) ? 'Verified' : 'Added') : 'Pending' ?></span>
        </h2>
        <p>Required before any payout can be made to you.<?= ($hasBank && empty($bankVerified)) ? ' Awaiting bank verification.' : '' ?></p>
        <a class="btn <?= $hasBank ? 'alt' : '' ?>" href="<?= site_url('profile') ?>">
          <?= $hasBank ? 'Review bank details' : 'Add bank account' ?>
        </a>
      </div>
    </div>
  </div>

  <!-- Step 4 — verification -->
  <div class="card">
    <div class="step">
      <div class="dot <?= $v >= 3 ? 'done' : 'todo' ?>"><?= $v >= 3 ? '✓' : '4' ?></div>
      <div style="flex:1">
        <h2>KYC &amp; verification <span class="pill <?= $statusTone ?>"><?= esc($statusLabel) ?></span></h2>
        <p>Once your details and payment are in, our team verifies the account and activates it.</p>
        <p class="note">
          Until verification completes, withdrawals, credit-note issuance, income adjustment and refunds
          stay locked. Your units/plot and payment are unaffected.
        </p>
      </div>
    </div>
  </div>
</div>
</body>
</html>
