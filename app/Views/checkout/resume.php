<?php
    $err = session()->getFlashdata('error');
    $ok  = session()->getFlashdata('success');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?= view('layouts/_favicon') ?>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Complete Your Profile | Nivara Grand</title>
<style>
:root{--navy:#173e62;--navy-d:#0f2c47;--lime:#b6df00;--ink:#0f172a;--body:#475569;--muted:#64748b;--line:#e2e8f0;--soft:#f7f9fb}
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:system-ui,-apple-system,"Segoe UI",Roboto,Arial,sans-serif;background:var(--soft);color:var(--ink);line-height:1.6}
.top{background:var(--navy);color:#fff;padding:16px 20px}
.top .brand{max-width:520px;margin:0 auto;font-weight:700}
.wrap{max-width:520px;margin:0 auto;padding:34px 20px 60px}
.card{background:#fff;border:1px solid var(--line);border-radius:14px;padding:26px;box-shadow:0 8px 26px rgba(15,44,71,.06)}
h1{font-size:1.35rem;font-weight:700;color:var(--navy);margin-bottom:6px}
.sub{color:var(--body);font-size:.92rem;margin-bottom:18px}
label{display:block;font-size:.76rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin:12px 0 6px}
input{width:100%;padding:12px 14px;border:1px solid var(--line);border-radius:9px;font-size:.98rem;font-family:inherit}
input:focus{outline:none;border-color:var(--navy);box-shadow:0 0 0 3px rgba(23,62,98,.12)}
.btn{display:block;width:100%;margin-top:20px;background:var(--navy);color:#fff;border:none;border-radius:9px;
  padding:14px;font-size:.95rem;font-weight:700;cursor:pointer}
.btn:hover{background:var(--navy-d)}
.msg{border-radius:9px;padding:12px 14px;font-size:.88rem;margin-bottom:16px}
.msg.err{background:#fef2f2;border:1px solid #fecaca;color:#991b1b}
.msg.ok{background:#f0fdf4;border:1px solid #bbf7d0;color:#166534}
.foot{margin-top:16px;font-size:.86rem;color:var(--body);text-align:center}
.foot a{color:#2f7db8;font-weight:600;text-decoration:none}
</style>
</head>
<body>
<div class="top"><div class="brand">Nivara Grand</div></div>
<div class="wrap">
  <div class="card">
    <h1>Complete your profile</h1>
    <p class="sub">Enter the email you used at checkout and we'll send you a secure link to get back into your account.</p>

    <?php if ($err): ?><div class="msg err"><?= esc($err) ?></div><?php endif; ?>
    <?php if ($ok):  ?><div class="msg ok"><?= esc($ok) ?></div><?php endif; ?>

    <form method="post" action="<?= site_url('complete-profile/send') ?>">
      <?= csrf_field() ?>
      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" required autocomplete="email" placeholder="you@example.com">
      <button type="submit" class="btn">Send me the link</button>
    </form>

    <div class="foot">Already set a password? <a href="<?= site_url('login') ?>">Log in</a></div>
  </div>
</div>
</body>
</html>
