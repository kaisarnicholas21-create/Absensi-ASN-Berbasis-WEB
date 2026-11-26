<?php $__env->startSection('title', 'Detail Absensi'); ?>

<?php $__env->startSection('content'); ?>

<div class="card">
  <h2><?php echo e($absensi->user->name); ?></h2>
  <div class="sub"><?php echo e($absensi->tanggal->translatedFormat('l, d F Y')); ?></div>
  <div style="margin-top:8px; display:flex; gap:6px; flex-wrap:wrap;">
    <span class="badge badge-<?php echo e(strtolower($absensi->lokasi_kerja)); ?>"><?php echo e($absensi->lokasi_kerja); ?></span>
    <?php if($absensi->unit_kerja): ?>
      <span class="badge" style="background:#f1ede0; color:#5b6472;"><?php echo e($absensi->unit_kerja); ?></span>
    <?php endif; ?>
  </div>
</div>

<div class="card">
  <h2>Presensi Masuk</h2>
  <?php if($absensi->foto_masuk): ?>
    <img src="<?php echo e(Storage::url($absensi->foto_masuk)); ?>" style="width:100%; border-radius:8px; margin-bottom:10px;">
  <?php endif; ?>
  <div class="sub">Jam: <?php echo e($absensi->jam_masuk ? \Carbon\Carbon::parse($absensi->jam_masuk)->format('H:i:s') : '—'); ?></div>
  <?php if($absensi->link_maps_masuk): ?>
    <a href="<?php echo e($absensi->link_maps_masuk); ?>" target="_blank" class="btn btn-outline">📍 Lihat Lokasi di Maps</a>
  <?php endif; ?>
</div>

<?php if($absensi->foto_pulang): ?>
<div class="card">
  <h2>Presensi Pulang</h2>
  <img src="<?php echo e(Storage::url($absensi->foto_pulang)); ?>" style="width:100%; border-radius:8px; margin-bottom:10px;">
  <div class="sub">Jam: <?php echo e(\Carbon\Carbon::parse($absensi->jam_pulang)->format('H:i:s')); ?></div>
  <?php if($absensi->link_maps_pulang): ?>
    <a href="<?php echo e($absensi->link_maps_pulang); ?>" target="_blank" class="btn btn-outline">📍 Lihat Lokasi di Maps</a>
  <?php endif; ?>
</div>
<?php endif; ?>


<?php if(Auth::user()->isAdmin()): ?>
  <a href="<?php echo e(route('absensi.dashboard')); ?>" class="btn btn-outline">← Kembali ke Dashboard</a>
<?php else: ?>
  <a href="<?php echo e(route('absensi.riwayat')); ?>" class="btn btn-outline">← Kembali ke Riwayat</a>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Downloads/PL/merged/resources/views/absensi/detail.blade.php ENDPATH**/ ?>