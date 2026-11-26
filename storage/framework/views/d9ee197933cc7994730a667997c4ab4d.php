<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — Absensi ASN</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{ --navy:#142238; --navy-deep:#0b1526; --gold:#b5892a; --paper:#f6f4ee; --ink:#1c2430; --ink-soft:#5b6472; --line:#e2ddd0; --bad:#a13d3d; }
  *{box-sizing:border-box;}
  body{margin:0; min-height:100vh; background:linear-gradient(180deg,var(--navy) 0%, var(--navy-deep) 60%, var(--paper) 60%);
       font-family:'Inter',sans-serif; display:flex; align-items:center; justify-content:center; padding:20px;}
  .login-card{background:#fff; border-radius:10px; padding:32px 26px; width:100%; max-width:360px; box-shadow:0 12px 30px rgba(11,21,38,0.25); border-top:4px solid var(--gold);}
  .login-card h1{font-family:'Source Serif 4',serif; font-size:19px; margin:0 0 3px; color:var(--navy);}
  .login-card p{margin:0 0 22px; font-size:12.5px; color:var(--ink-soft);}
  label{display:block; font-size:12.5px; font-weight:600; color:var(--ink-soft); margin:14px 0 5px;}
  input{width:100%; padding:11px 12px; border:1px solid var(--line); border-radius:6px; font-size:14px;}
  input:focus{outline:2px solid var(--gold); outline-offset:1px;}
  .field-error{color:var(--bad); font-size:12px; margin-top:5px;}
  button{width:100%; margin-top:22px; background:var(--navy); color:#fff; border:none; border-radius:7px; padding:13px; font-size:14.5px; font-weight:600; cursor:pointer;}
  button:hover{background:var(--navy-deep);}
  .hint{margin-top:18px; font-size:11px; color:var(--ink-soft); line-height:1.6; background:#faf8f2; border:1px solid var(--line); padding:10px 12px; border-radius:6px;}
</style>
</head>
<body>
  <div class="login-card">
    <h1>Absensi ASN</h1>
    <p>Kapuslapbinkuhan Kemhan — Presensi WFH/WFO via Web</p>

    <form method="POST" action="<?php echo e(route('login')); ?>">
      <?php echo csrf_field(); ?>
      <label for="email">Email</label>
      <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" autofocus required>
      <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="field-error"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

      <label for="password">Kata Sandi</label>
      <input type="password" id="password" name="password" required>

      <button type="submit">Masuk</button>
    </form>

    <div class="hint">
      Akun contoh (dari seeder):<br>
      Admin — admin@kapuslapbinkuhan.mil.id / password<br>
      ASN — budi@kapuslapbinkuhan.mil.id / password
    </div>
  </div>
</body>
</html>
<?php /**PATH /Users/macbook/Documents/absensi-asn-kapuslapbinkuhan/resources/views/auth/login.blade.php ENDPATH**/ ?>