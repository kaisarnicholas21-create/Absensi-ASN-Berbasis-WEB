<?php $__env->startSection('title', 'Riwayat'); ?>

<?php $__env->startSection('content'); ?>

<div class="card">
  <h2>Riwayat Presensi</h2>
  <div class="sub">Riwayat kehadiran kamu</div>

  <?php if($riwayat->isEmpty()): ?>
    <div class="empty-state">Belum ada riwayat presensi.</div>
  <?php else: ?>
    <table class="data-table">
      <thead>
        <tr><th>Tanggal</th><th>Masuk</th><th>Pulang</th><th>Lokasi</th><th>Unit</th><th>Status</th></tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td class="mono"><?php echo e($r->tanggal->format('d-m-Y')); ?></td>
            <td class="mono"><?php echo e($r->jam_masuk ? \Carbon\Carbon::parse($r->jam_masuk)->format('H:i') : '—'); ?></td>
            <td class="mono"><?php echo e($r->jam_pulang ? \Carbon\Carbon::parse($r->jam_pulang)->format('H:i') : '—'); ?></td>
            <td><span class="badge badge-<?php echo e(strtolower($r->lokasi_kerja)); ?>"><?php echo e($r->lokasi_kerja); ?></span></td>
            <td style="font-size:11.5px; color:var(--ink-soft);"><?php echo e($r->unit_kerja ?? '—'); ?></td>
            <td><?php if($r->status): ?><span class="badge badge-<?php echo e($r->status); ?>"><?php echo e($r->status); ?></span><?php endif; ?></td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
    <div style="margin-top:14px;"><?php echo e($riwayat->links()); ?></div>
  <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Documents/absensi-asn-kapuslapbinkuhan/resources/views/absensi/riwayat.blade.php ENDPATH**/ ?>