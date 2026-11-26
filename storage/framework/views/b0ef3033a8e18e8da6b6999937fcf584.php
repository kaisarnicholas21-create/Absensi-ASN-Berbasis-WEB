<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Masuk — Absensi ASN</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
  :root{
    --maroon-deep:#3d0b0b; --maroon-bright:#a52a2a;
    --brown-dark:#3b2620; --brown-darker:#2c1c17;
    --ink:#241713; --ink-soft:#6b5c56; --line:#e6ded2; --bad:#a13d3d;
  }
  *{box-sizing:border-box;}
  html,body{height:100%;}
  body{
    margin:0; font-family:'Inter',sans-serif; display:flex; flex-direction:column;
    background-color: var(--maroon-deep);
    background-image:
      url('/images/bg-login.jpg'),
      radial-gradient(ellipse 60% 40% at 20% 6%, rgba(255,255,255,0.16), transparent 55%),
      radial-gradient(ellipse 55% 35% at 85% 25%, rgba(0,0,0,0.28), transparent 60%),
      linear-gradient(165deg, #8a1c1c 0%, #6b1414 45%, #3d0b0b 100%);
    background-size: cover, cover, cover, cover;
    background-position: center;
    background-repeat: no-repeat;
    min-height:100vh;
  }

  .top-emblem{
    flex:0 0 auto; display:flex; align-items:center; justify-content:center;
    padding:56px 20px 24px;
  }
  .top-emblem .badge{
    width:150px; height:150px; border-radius:50%; background:rgba(255,255,255,0.95);
    display:flex; align-items:center; justify-content:center; overflow:hidden;
    box-shadow:0 8px 26px rgba(0,0,0,0.3); font-size:64px;
  }
  .top-emblem .badge img{width:100%; height:100%; object-fit:cover;}

  .login-wrap{flex:1 1 auto; display:flex; align-items:flex-end; justify-content:center; padding:0 18px;}
  .login-card{
    background:#fff; border-radius:26px 26px 0 0; padding:34px 26px 40px; width:100%; max-width:400px;
    box-shadow:0 -10px 40px rgba(0,0,0,0.25);
  }

  /* Di layar lebar (laptop/desktop), tampilkan sebagai kartu yang benar-benar
     di tengah (horizontal & vertikal), bukan menempel di bawah seperti di HP.
     Kartunya juga dibuat lebih besar khusus untuk layar desktop, sementara
     tampilan di HP tidak diubah sama sekali. */
  @media (min-width: 640px){
    .top-emblem{padding:36px 20px 0;}
    .top-emblem .badge{width:170px; height:170px;}
    .login-wrap{align-items:center; padding:24px 18px;}
    .login-card{
      max-width:480px; border-radius:26px; padding:44px 42px 48px;
      box-shadow:0 20px 60px rgba(0,0,0,0.35);
    }
    .login-card h1{font-size:27px;}
    .login-card p{font-size:14.5px; margin-bottom:30px;}
    label{font-size:14px; margin:16px 0 7px;}
    input{padding:14px 16px; font-size:15px; border-radius:14px;}
    button{padding:16px; font-size:15.5px; margin-top:28px;}
  }

  @media (min-width: 1024px){
    .login-card{max-width:540px; padding:52px 50px 56px;}
    .login-card h1{font-size:30px;}
  }
  .login-card h1{font-family:'Source Serif 4',serif; font-size:22px; margin:0 0 4px; color:var(--ink); text-align:center; font-weight:700;}
  .login-card p{margin:0 0 24px; font-size:13px; color:var(--ink-soft); text-align:center;}
  label{display:block; font-size:13px; font-weight:600; color:var(--ink); margin:14px 0 6px;}
  input{width:100%; padding:12px 14px; border:1px solid var(--line); border-radius:12px; font-size:14px;}
  input:focus{outline:2px solid var(--maroon-bright); outline-offset:1px;}
  .field-error{color:var(--bad); font-size:12px; margin-top:5px;}
  button{width:100%; margin-top:24px; background:var(--brown-dark); color:#fff; border:none; border-radius:999px; padding:15px; font-size:14.5px; font-weight:600; cursor:pointer;}
  button:hover{background:var(--brown-darker);}
</style>
</head>
<body>

  <div class="top-emblem">
    <div class="badge" id="logoBadge">
      <img src="/images/logo-kemhan.png" alt="Logo" onerror="this.remove(); document.getElementById('logoBadge').innerHTML='🛡️';">
    </div>
  </div>

  <div class="login-wrap">
    <div class="login-card">
      <h1>Absensi ASN</h1>
      <p>Presensi WFH/WFO Kemhan</p>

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
    </div>
  </div>

</body>
</html>
<?php /**PATH /Users/macbook/Downloads/PL/merged/resources/views/auth/login.blade.php ENDPATH**/ ?>