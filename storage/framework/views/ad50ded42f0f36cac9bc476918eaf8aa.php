<?php $__env->startSection('title', 'Dashboard Admin'); ?>

<?php $__env->startSection('content'); ?>

<div class="card">
  <h2>Rekap Kehadiran</h2>
  <form method="GET" action="<?php echo e(route('absensi.dashboard')); ?>" style="display:flex; gap:8px; margin-bottom:4px;">
    <input type="date" name="tanggal" value="<?php echo e($tanggal); ?>" onchange="this.form.submit()"
           style="flex:1; padding:9px; border:1px solid var(--line); border-radius:6px; font-size:13px;">
  </form>
</div>

<div class="card">
  <div class="status-row">
    <div class="status-box"><div class="label">Total ASN</div><div class="val mono"><?php echo e($summary['total_asn']); ?></div></div>
    <div class="status-box done"><div class="label">Hadir</div><div class="val mono"><?php echo e($summary['hadir']); ?></div></div>
  </div>
  <div class="status-row">
    <div class="status-box"><div class="label">Terlambat</div><div class="val mono"><?php echo e($summary['terlambat']); ?></div></div>
    <div class="status-box"><div class="label">Belum Presensi</div><div class="val mono"><?php echo e($summary['belum_presensi']); ?></div></div>
  </div>
  <div class="status-row">
    <div class="status-box"><div class="label">WFH</div><div class="val mono"><?php echo e($summary['wfh']); ?></div></div>
    <div class="status-box"><div class="label">WFO</div><div class="val mono"><?php echo e($summary['wfo']); ?></div></div>
  </div>
</div>

<div class="card">
  <h2>Detail Kehadiran — <?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')); ?></h2>

  <?php if($absensiHariItu->isEmpty()): ?>
    <div class="empty-state">Belum ada yang presensi pada tanggal ini.</div>
  <?php else: ?>
    <table class="data-table">
      <thead>
        <tr><th>Nama</th><th>Unit</th><th>Masuk</th><th>Lokasi</th><th>Status</th><th></th></tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $absensiHariItu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td><?php echo e($a->user->name); ?></td>
            <td style="font-size:11.5px; color:var(--ink-soft); max-width:140px;"><?php echo e($a->unit_kerja ?? '—'); ?></td>
            <td class="mono"><?php echo e($a->jam_masuk ? \Carbon\Carbon::parse($a->jam_masuk)->format('H:i') : '—'); ?></td>
            <td><span class="badge badge-<?php echo e(strtolower($a->lokasi_kerja)); ?>"><?php echo e($a->lokasi_kerja); ?></span></td>
            <td><?php if($a->status): ?><span class="badge badge-<?php echo e($a->status); ?>"><?php echo e($a->status); ?></span><?php endif; ?></td>
            <td><a href="<?php echo e(route('absensi.detail', $a)); ?>" style="font-size:12px; color:var(--navy); font-weight:600;">Lihat →</a></td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
  <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Documents/absensi-asn-kapuslapbinkuhan/resources/views/absensi/dashboard.blade.php ENDPATH**/ ?>