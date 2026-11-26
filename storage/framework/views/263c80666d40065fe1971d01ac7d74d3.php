<?php $__env->startSection('title', 'Riwayat'); ?>

<?php $__env->startSection('content'); ?>

<div class="card">
  <h2>Riwayat Presensi</h2>
  <div class="sub">Riwayat Kehadiran Kamu</div>

  <?php if($riwayat->isEmpty()): ?>
    <div class="empty-state">Belum ada riwayat presensi.</div>
  <?php else: ?>
    <div class="table-scroll" style="margin-top:14px;">
      <table class="data-table">
        <thead>
          <tr><th class="col-fit">Tanggal</th><th class="col-fit">Masuk</th><th class="col-fit">Pulang</th><th class="col-fit">Lokasi</th><th>Unit</th><th class="col-fit">Status</th><th class="col-fit"></th></tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="mono" style="white-space:nowrap;"><?php echo e($r->tanggal->format('d-m-Y')); ?></td>
              <td class="mono"><?php echo e($r->jam_masuk ? \Carbon\Carbon::parse($r->jam_masuk)->format('H:i') : '—'); ?></td>
              <td class="mono"><?php echo e($r->jam_pulang ? \Carbon\Carbon::parse($r->jam_pulang)->format('H:i') : '—'); ?></td>
              <td><span class="badge badge-<?php echo e(strtolower($r->lokasi_kerja)); ?>"><?php echo e($r->lokasi_kerja); ?></span></td>
              <td style="font-size:11px; color:var(--ink-soft);"><?php echo e($r->unit_kerja ?? '—'); ?></td>
              <td><?php if($r->status): ?><span class="badge badge-<?php echo e($r->status); ?>"><?php echo e($r->status); ?></span><?php endif; ?></td>
              
              <td class="col-fit"><a href="<?php echo e(route('absensi.riwayat.detail', $r)); ?>" style="font-size:12px; color:var(--navy); font-weight:600;">Lihat →</a></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px;"><?php echo e($riwayat->links()); ?></div>
  <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Downloads/PL/merged/resources/views/absensi/riwayat.blade.php ENDPATH**/ ?>