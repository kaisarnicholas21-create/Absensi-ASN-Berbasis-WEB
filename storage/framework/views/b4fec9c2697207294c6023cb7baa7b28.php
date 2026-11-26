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
    --maroon-deep:#3d0b0b; --maroon:#7a1414; --maroon-bright:#a52a2a;
    --brown-dark:#3b2620; --brown-darker:#2c1c17;
    --cream:#faf7f0; --card:#ffffff;
    --ink:#241713; --ink-soft:#6b5c56; --line:#e6ded2;
    --good:#3f6f52; --bad:#a13d3d;
  }
  *{box-sizing:border-box;}
  html,body{height:100%; overflow-x:hidden; max-width:100%;}
  body{
    margin:0; color:var(--ink); font-family:'Inter',sans-serif; -webkit-font-smoothing:antialiased;
    padding-bottom:76px;
    background-color: var(--maroon-deep);
    background-image:
      url('/images/bg-texture.jpg'),
      radial-gradient(ellipse 60% 40% at 15% 8%, rgba(255,255,255,0.14), transparent 55%),
      radial-gradient(ellipse 55% 35% at 85% 22%, rgba(0,0,0,0.28), transparent 60%),
      linear-gradient(165deg, #8a1c1c 0%, #6b1414 45%, #3d0b0b 100%);
    background-size: cover, cover, cover, cover;
    background-position: center, center, center, center;
    background-repeat: no-repeat;
    background-attachment: scroll;
    min-height:100vh;
  }
  .mono{font-family:'IBM Plex Mono',monospace;}

  header.topbar{
    padding:20px 18px 10px; display:flex; align-items:center; justify-content:space-between;
  }
  .logo-badge{
    width:52px; height:52px; border-radius:50%; background:rgba(255,255,255,0.92);
    display:flex; align-items:center; justify-content:center; overflow:hidden;
    box-shadow:0 2px 10px rgba(0,0,0,0.25); font-size:24px;
  }
  .logo-badge img{width:100%; height:100%; object-fit:cover;}
  .logout-btn{
    width:38px; height:38px; border-radius:50%; background:rgba(0,0,0,0.35); border:none;
    display:flex; align-items:center; justify-content:center; cursor:pointer;
  }
  .logout-btn svg{width:17px; height:17px;}

  main{max-width:480px; width:100%; margin:0 auto; padding:6px 16px 18px;}

  .card, .lokasi-info span, .sub{word-break:break-word; overflow-wrap:break-word;}

  .alert{padding:11px 16px; border-radius:14px; font-size:13px; margin-bottom:16px; background:var(--card);}
  .alert-success{color:var(--good); border-left:4px solid var(--good);}
  .alert-error{color:var(--bad); border-left:4px solid var(--bad);}

  .card{background:var(--card); border-radius:22px; padding:22px; margin-bottom:18px; box-shadow:0 10px 30px rgba(0,0,0,0.22);}
  .card h2{font-family:'Source Serif 4',serif; font-size:17px; margin:0 0 4px; color:var(--ink); font-weight:700;}
  .card .sub{font-size:12.5px; color:var(--ink-soft); margin-bottom:2px;}

  .status-row{display:flex; gap:12px; margin-top:14px;}
  .status-box{flex:1; background:var(--cream); border-radius:14px; padding:16px 12px; text-align:center;}
  .status-box .label{font-size:10.5px; text-transform:uppercase; letter-spacing:.06em; color:var(--ink-soft); font-family:'IBM Plex Mono',monospace; margin-bottom:8px;}
  .status-box .val{font-family:'Source Serif 4',serif; font-weight:700; font-size:17px; color:var(--ink);}
  .status-box.done .val{color:var(--good);}

  .badge{display:inline-block; font-size:10.5px; font-weight:600; padding:4px 11px; border-radius:20px; font-family:'IBM Plex Mono',monospace; white-space:nowrap;}
  .badge-hadir{background:#e9f2ea; color:var(--good);}
  .badge-terlambat{background:#fbeaea; color:var(--bad);}
  .badge-wfh{background:#eef0f5; color:#3a4a63;}
  .badge-wfo{background:#f3ede0; color:#8a6d3b;}
  .badge-admin{background:#f1e0e0; color:var(--maroon);}
  .badge-asn{background:#eef0f5; color:#3a4a63;}

  .btn{
    display:flex; align-items:center; justify-content:center; gap:8px; width:100%;
    border:none; border-radius:999px; padding:15px; font-size:14.5px; font-weight:600; cursor:pointer;
    text-decoration:none; margin-top:10px;
  }
  .btn-primary{background:var(--brown-dark); color:#fff;}
  .btn-primary:hover{background:var(--brown-darker);}
  .btn-primary:disabled{background:#c9beb8; color:#8a8078; cursor:not-allowed;}
  .btn-outline{background:#fff; border:1px solid var(--line); color:var(--ink); border-radius:14px;}
  .btn-sm{padding:8px 14px; font-size:12.5px; width:auto; min-width:84px; margin-top:0; border-radius:999px;}
  .btn-danger-sm{padding:8px 14px; font-size:12.5px; width:auto; min-width:84px; margin-top:0; background:#fff; border:1px solid var(--bad); color:var(--bad); border-radius:999px;}

  nav.bottom-nav{
    position:fixed; bottom:0; left:0; right:0; background:var(--card);
    border-radius:22px 22px 0 0; box-shadow:0 -6px 24px rgba(0,0,0,0.18);
    display:flex; z-index:10; padding:4px 0 2px;
  }
  nav.bottom-nav a{
    flex:1; text-align:center; padding:12px 0 10px; text-decoration:none; color:#b6ada7; font-size:12.5px; font-weight:500;
  }
  nav.bottom-nav a.active{color:var(--ink); font-weight:700;}

  /* Tabel Riwayat memakai tampilan kartu di layar sempit (lihat blok
     @media di bawah). Tabel Rekap & Kelola ASN memakai class tambahan
     "tbl-scroll" agar tetap berbentuk tabel di semua ukuran layar dan
     hanya digeser ke samping (scroll horizontal) saat layar sempit. */
  .table-scroll, .table-wrap{overflow-x:auto; -webkit-overflow-scrolling:touch; margin:0 -4px; max-width:100%;}
  table.data-table{width:100%; border-collapse:collapse; font-size:12px; table-layout:auto;}
  table.data-table th{
    text-align:left; font-family:'Source Serif 4',serif; font-weight:700; font-size:12px;
    color:var(--ink); padding:8px 8px; border-bottom:2px solid var(--ink); white-space:nowrap;
  }
  /* Kolom pendek (tanggal, jam, badge, tombol aksi) menyusut sesuai isinya.
     Class col-fit wajib dipasang di <th> dan <td> pada kolom yang sama,
     supaya perhitungan lebar kolom konsisten. */
  table.data-table th.col-fit, table.data-table td.col-fit{width:1%; white-space:nowrap;}
  table.data-table td{padding:10px 8px; border-bottom:1px solid #f0ede4; vertical-align:top; word-break:break-word;}

  /* Mode "scroll": Rekap & Kelola ASN */
  table.data-table.tbl-scroll{min-width:0;}
  table.data-table.tbl-scroll td{overflow-wrap:break-word; word-break:normal;}
  /* Kolom teks panjang (bukan col-fit) diberi lebar minimum agar tidak
     terpepet sampai kata terpecah huruf per huruf. */
  table.data-table.tbl-scroll td:not(.col-fit){min-width:130px;}
  /* Kolom aksi boleh membungkus tombolnya ke baris berikutnya, bukan
     dipaksa satu baris, supaya tidak melebarkan tabel secara berlebihan. */
  table.data-table.tbl-scroll td.col-actions{white-space:normal; width:1%;}

  /* Mode "kartu": Riwayat, di layar sempit (<=640px). Kolom pertama
     menjadi judul baris, kolom lain berjajar rapi di bawahnya. */
  @media (max-width: 640px){
    table.data-table:not(.tbl-scroll) thead{display:none;}
    table.data-table:not(.tbl-scroll),
    table.data-table:not(.tbl-scroll) tbody,
    table.data-table:not(.tbl-scroll) tr,
    table.data-table:not(.tbl-scroll) td{display:block; width:100%;}
    table.data-table:not(.tbl-scroll) tr{border-bottom:1px solid #f0ede4; padding:12px 0; display:flex; flex-wrap:wrap; align-items:center; gap:6px 10px;}
    table.data-table:not(.tbl-scroll) tr:last-child{border-bottom:none;}
    table.data-table:not(.tbl-scroll) td{border-bottom:none; padding:0; width:auto;}
    table.data-table:not(.tbl-scroll) tr td:first-child{
      flex:1 1 100%; font-family:'IBM Plex Mono',monospace; font-weight:600; font-size:12.5px; color:var(--ink);
      margin-bottom:2px;
    }
  }

  form.stack label{display:block; font-size:13px; font-weight:600; color:var(--ink); margin:14px 0 6px;}
  form.stack input, form.stack select{
    width:100%; padding:11px 13px; border:1px solid var(--line); border-radius:12px; font-size:13.5px;
    font-family:'Inter', sans-serif; color:var(--ink); background:#fff;
  }
  form.stack select{
    appearance:none; -webkit-appearance:none;
    background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 20 20' fill='%236b5c56'%3E%3Cpath fill-rule='evenodd' d='M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z' clip-rule='evenodd'/%3E%3C/svg%3E");
    background-repeat:no-repeat; background-position:right 13px center; background-size:16px;
    padding-right:38px; max-width:100%; text-overflow:ellipsis; white-space:nowrap; overflow:hidden;
  }
  form.stack input:focus, form.stack select:focus{outline:2px solid var(--maroon-bright); outline-offset:1px;}
  .form-actions{margin-top:22px; display:flex; gap:10px;}
  .field-error{color:var(--bad); font-size:12px; margin-top:4px;}
  .empty-state{padding:24px; text-align:center; color:var(--ink-soft); font-size:13px;}

  /* Pilihan lokasi kerja (WFH/WFO) */
  .choice-row{display:flex; gap:10px; margin-top:10px;}
  .choice-box{
    flex:1; border:1.5px solid var(--line); border-radius:14px; padding:13px; text-align:center;
    display:flex; align-items:center; justify-content:center; gap:8px; cursor:pointer; font-size:13.5px;
  }
  .choice-box.selected{border-color:var(--brown-dark); background:#faf6f2;}
  .choice-box input{accent-color: var(--brown-dark); width:15px; height:15px;}

  /* Kotak kamera */
  .camera-box{
    position:relative; border:1.5px solid var(--line); border-radius:16px; overflow:hidden;
    background:#fbfaf7; aspect-ratio: 3/4; margin-top:14px;
    display:flex; align-items:center; justify-content:center;
  }
  .camera-box video, .camera-box canvas{width:100%; height:100%; object-fit:cover; display:block;}
  /* Preview kamera depan ditampilkan mirror (seperti cermin) supaya terasa
     alami saat mengambil posisi selfie. Foto yang disimpan diambil langsung
     dari video asli (bukan dari tampilan mirror ini), sehingga hasil foto
     tetap dalam orientasi yang benar. */
  .camera-box video{transform: scaleX(-1);}
  .camera-placeholder{position:absolute; inset:0; display:flex; align-items:center; justify-content:center; color:#c9beb8; pointer-events:none;}
  .camera-placeholder svg{width:52px; height:52px;}

  .lokasi-info{display:flex; align-items:flex-start; gap:7px; font-size:12px; color:var(--ink-soft); margin-top:12px; line-height:1.5;}
  .lokasi-info svg{width:15px; height:15px; flex-shrink:0; margin-top:2px; color:var(--maroon);}

  /* Wadah dengan scroll vertikal khusus untuk bagian ini */
  .scroll-only{max-height:60vh; overflow-y:auto; overflow-x:hidden; -webkit-overflow-scrolling:touch; padding-right:2px; margin-top:2px;}
  .scroll-only::-webkit-scrollbar{width:5px;}
  .scroll-only::-webkit-scrollbar-thumb{background:var(--line); border-radius:10px;}

  @media (max-width: 480px){
    main{padding:6px 12px 18px;}
    header.topbar{padding:16px 14px 8px;}
  }

  /* Di layar lebih lebar (tablet/desktop), beri ruang ekstra supaya tabel
     Rekap & Kelola ASN muat semua kolomnya tanpa perlu digeser ke samping. */
  @media (min-width: 760px){
    main{max-width:680px;}
    table.data-table{font-size:13px;}
  }

  /* Halaman "Kelola ASN" tabelnya punya banyak kolom dengan teks panjang
     (mis. nama unit kerja), jadi khusus halaman ini kontainernya dibuat
     jauh lebih lebar saat di desktop supaya tabel tidak terpotong.
     Tampilan di HP tetap sama seperti sebelumnya karena aturan ini hanya
     berlaku mulai ukuran layar tablet/desktop ke atas. */
  @media (min-width: 760px){
    main.wide{max-width:1100px;}
  }
  @media (min-width: 1280px){
    main.wide{max-width:1280px;}
  }
</style>
</head>
<body>

<header class="topbar">
  <div class="logo-badge" id="logoBadge">
    <img src="/images/logo-kemhan.png" alt="Logo" onerror="this.remove(); document.getElementById('logoBadge').innerHTML='🛡️';">
  </div>
  <form action="<?php echo e(route('logout')); ?>" method="POST">
    <?php echo csrf_field(); ?>
    <button type="submit" class="logout-btn" title="Keluar">
      <svg viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4"/>
        <polyline points="16 17 21 12 16 7"/>
        <line x1="21" y1="12" x2="9" y2="12"/>
      </svg>
    </button>
  </form>
</header>

<main class="<?php echo e(request()->routeIs('admin.users.*') ? 'wide' : ''); ?>">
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
<?php /**PATH /Users/macbook/Downloads/PL/merged/resources/views/layouts/app.blade.php ENDPATH**/ ?>