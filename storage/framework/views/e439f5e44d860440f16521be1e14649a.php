<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0">
<title><?php echo $__env->yieldContent('title', 'Absensi ASN'); ?></title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Source+Serif+4:opsz,wght@8..60,600;8..60,700&family=Inter:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">
<style>
  :root{
    --navy:#142238; --navy-deep:#0b1526; --maroon:#7a2e2e; --gold:#b5892a;
    --paper:#f6f4ee; --card:#ffffff; --ink:#1c2430; --ink-soft:#5b6472; --line:#e2ddd0;
    --good:#3f6f52; --bad:#a13d3d;
  }
  *{box-sizing:border-box;}
  body{margin:0; background:var(--paper); color:var(--ink); font-family:'Inter',sans-serif;
       -webkit-font-smoothing:antialiased; padding-bottom:70px;}
  .mono{font-family:'IBM Plex Mono',monospace;}

  header.topbar{
    background:linear-gradient(180deg,var(--navy) 0%,var(--navy-deep) 100%);
    color:#f2ede0; padding:16px 18px; border-bottom:3px solid var(--gold);
    display:flex; align-items:center; justify-content:space-between;
    position:sticky; top:0; z-index:10;
  }
  header.topbar .brand{font-family:'Source Serif 4',serif; font-size:16px; font-weight:700;}
  header.topbar .brand small{display:block; font-family:'Inter',sans-serif; font-weight:400; font-size:10.5px; color:#a9b3c4;}
  header.topbar form{margin:0;}
  header.topbar button{
    background:rgba(255,255,255,0.08); border:1px solid rgba(255,255,255,0.15); color:#f2ede0;
    padding:7px 12px; border-radius:5px; font-size:12px; cursor:pointer;
  }

  main{max-width:520px; margin:0 auto; padding:18px 16px 20px;}

  .alert{padding:11px 14px; border-radius:6px; font-size:13px; margin-bottom:16px;}
  .alert-success{background:#eef4ee; border:1px solid #bcd6bf; color:var(--good);}
  .alert-error{background:#fbeaea; border:1px solid #e3b3b3; color:var(--bad);}

  .card{background:var(--card); border:1px solid var(--line); border-radius:8px; padding:18px; margin-bottom:16px;}
  .card h2{font-family:'Source Serif 4',serif; font-size:16px; margin:0 0 4px; color:var(--navy);}
  .card .sub{font-size:12px; color:var(--ink-soft); margin-bottom:12px;}

  .status-row{display:flex; gap:10px; margin-bottom:6px;}
  .status-box{flex:1; background:#faf8f2; border:1px solid var(--line); border-radius:6px; padding:12px; text-align:center;}
  .status-box .label{font-size:10px; text-transform:uppercase; letter-spacing:.05em; color:var(--ink-soft); font-family:'IBM Plex Mono',monospace; margin-bottom:4px;}
  .status-box .val{font-family:'Source Serif 4',serif; font-weight:700; font-size:18px; color:var(--navy);}
  .status-box.done .val{color:var(--good);}

  .badge{display:inline-block; font-size:10.5px; font-weight:600; padding:3px 9px; border-radius:20px; font-family:'IBM Plex Mono',monospace;}
  .badge-hadir{background:#e9f2ea; color:var(--good);}
  .badge-terlambat{background:#fbeaea; color:var(--bad);}
  .badge-wfh{background:#e7eef5; color:#2f4a63;}
  .badge-wfo{background:#f1ede0; color:#8a6d3b;}
  .badge-admin{background:#f1e0e0; color:var(--maroon);}
  .badge-asn{background:#e7eef5; color:#2f4a63;}

  .btn{
    display:flex; align-items:center; justify-content:center; gap:8px; width:100%;
    border:none; border-radius:8px; padding:14px; font-size:14.5px; font-weight:600; cursor:pointer;
    text-decoration:none; margin-top:8px;
  }
  .btn-primary{background:var(--navy); color:#fff;}
  .btn-primary:disabled{background:#9aa4b5; cursor:not-allowed;}
  .btn-maroon{background:var(--maroon); color:#fff;}
  .btn-outline{background:#fff; border:1px solid var(--line); color:var(--ink);}
  .btn-sm{padding:8px 12px; font-size:12.5px; width:auto; margin-top:0;}
  .btn-danger-sm{padding:8px 12px; font-size:12.5px; width:auto; margin-top:0; background:#fff; border:1px solid var(--bad); color:var(--bad);}

  nav.bottom-nav{
    position:fixed; bottom:0; left:0; right:0; background:var(--card); border-top:1px solid var(--line);
    display:flex; z-index:10;
  }
  nav.bottom-nav a{
    flex:1; text-align:center; padding:11px 0 9px; text-decoration:none; color:var(--ink-soft); font-size:11px;
  }
  nav.bottom-nav a.active{color:var(--navy); font-weight:700; border-top:2px solid var(--gold); margin-top:-1px;}

  table.data-table{width:100%; border-collapse:collapse; font-size:12.5px;}
  table.data-table th{
    text-align:left; font-family:'IBM Plex Mono',monospace; font-size:10px; text-transform:uppercase;
    color:var(--ink-soft); padding:8px 6px; border-bottom:1px solid var(--line);
  }
  table.data-table td{padding:9px 6px; border-bottom:1px solid #f0ede4; vertical-align:middle;}

  form.stack label{display:block; font-size:12.5px; font-weight:600; color:var(--ink-soft); margin:14px 0 5px;}
  form.stack input, form.stack select{
    width:100%; padding:9px 11px; border:1px solid var(--line); border-radius:5px; font-size:13.5px;
    font-family:'Inter', sans-serif; color:var(--ink); background:#fff;
  }
  form.stack input:focus, form.stack select:focus{outline:2px solid var(--gold); outline-offset:1px;}
  .form-actions{margin-top:22px; display:flex; gap:10px;}
  .field-error{color:var(--bad); font-size:12px; margin-top:4px;}
  .empty-state{padding:24px; text-align:center; color:var(--ink-soft); font-size:13px;}

  @media (max-width: 900px){
    .status-row{flex-wrap:wrap;}
    main{padding:18px 14px 20px;}
    header.topbar{padding:14px 16px;}
  }
</style>
</head>
<body>

<header class="topbar">
  <div class="brand">Absensi ASN<small><?php echo e(auth()->user()->jabatan ?? 'Kapuslapbinkuhan Kemhan'); ?></small></div>
  <form action="<?php echo e(route('logout')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <button type="submit">Keluar</button>
  </form>
</header>

<main>
  <?php if(session('success')): ?><div class="alert alert-success"><?php echo e(session('success')); ?></div><?php endif; ?>
  <?php if(session('error')): ?><div class="alert alert-error"><?php echo e(session('error')); ?></div><?php endif; ?>

  <?php echo $__env->yieldContent('content'); ?>
</main>

<nav class="bottom-nav">
  <a href="<?php echo e(route('absensi.beranda')); ?>" class="<?php echo e(request()->routeIs('absensi.beranda') ? 'active' : ''); ?>">Beranda</a>
  <a href="<?php echo e(route('absensi.riwayat')); ?>" class="<?php echo e(request()->routeIs('absensi.riwayat') ? 'active' : ''); ?>">Riwayat</a>
  <?php if(auth()->guard()->check()): ?>
    <?php if(auth()->user()->isAdmin()): ?>
      <a href="<?php echo e(route('absensi.dashboard')); ?>" class="<?php echo e(request()->routeIs('absensi.dashboard') || request()->routeIs('absensi.detail') ? 'active' : ''); ?>">Rekap</a>
      <a href="<?php echo e(route('admin.users.index')); ?>" class="<?php echo e(request()->routeIs('admin.users.*') ? 'active' : ''); ?>">Kelola ASN</a>
    <?php endif; ?>
  <?php endif; ?>
</nav>

</body>
</html>
<?php /**PATH /Users/macbook/Documents/absensi-asn-kapuslapbinkuhan/resources/views/layouts/app.blade.php ENDPATH**/ ?>