<?php $__env->startSection('title', 'Detail ASN — ' . $asn->name); ?>

<?php $__env->startSection('content'); ?>

<div class="card">
  <h2><?php echo e($asn->name); ?></h2>
  <div class="sub"><?php echo e($asn->jabatan ?? '—'); ?></div>
  <div class="sub" style="margin-top:2px;"><?php echo e($asn->email); ?><?php if($asn->nip): ?> &middot; NIP <?php echo e($asn->nip); ?><?php endif; ?></div>
  <div class="sub" style="margin-top:2px;">Unit Kerja: <strong><?php echo e($asn->unit_kerja ?? 'Belum diatur'); ?></strong></div>
</div>

<div class="card">
  <h2>Rekap Sepanjang Waktu</h2>
  <div class="status-row">
    <div class="status-box"><div class="label">Total Presensi</div><div class="val mono"><?php echo e($statAsn['total_presensi']); ?></div></div>
    <div class="status-box done"><div class="label">Hadir</div><div class="val mono"><?php echo e($statAsn['hadir']); ?></div></div>
  </div>
  <div class="status-row">
    <div class="status-box"><div class="label">Terlambat</div><div class="val mono"><?php echo e($statAsn['terlambat']); ?></div></div>
  </div>
  <div class="status-row">
    <div class="status-box"><div class="label">WFH</div><div class="val mono"><?php echo e($statAsn['wfh']); ?></div></div>
    <div class="status-box"><div class="label">WFO</div><div class="val mono"><?php echo e($statAsn['wfo']); ?></div></div>
  </div>
</div>

<div class="card">
  <h2>Riwayat Presensi</h2>

  <?php if($riwayat->isEmpty()): ?>
    <div class="empty-state">Belum ada riwayat presensi untuk ASN ini.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table tbl-scroll">
        <thead>
          <tr><th class="col-fit">Tanggal</th><th class="col-fit">Masuk</th><th class="col-fit">Pulang</th><th class="col-fit">Lokasi</th><th>Unit</th><th class="col-fit">Status</th><th class="col-fit">Peta</th><th class="col-fit"></th></tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td class="col-fit mono"><?php echo e($r->tanggal->format('d-m-Y')); ?></td>
              <td class="col-fit mono"><?php echo e($r->jam_masuk ? \Carbon\Carbon::parse($r->jam_masuk)->format('H:i') : '—'); ?></td>
              <td class="col-fit mono"><?php echo e($r->jam_pulang ? \Carbon\Carbon::parse($r->jam_pulang)->format('H:i') : '—'); ?></td>
              <td class="col-fit"><span class="badge badge-<?php echo e(strtolower($r->lokasi_kerja)); ?>"><?php echo e($r->lokasi_kerja); ?></span></td>
              <td style="font-size:11.5px; color:var(--ink-soft);"><?php echo e($r->unit_kerja ?? '—'); ?></td>
              <td class="col-fit"><?php if($r->status): ?><span class="badge badge-<?php echo e($r->status); ?>"><?php echo e($r->status); ?></span><?php endif; ?></td>
              <td class="col-fit">
                <?php if($r->lat_masuk || $r->lat_pulang): ?>
                  <details>
                    <summary style="cursor:pointer; font-size:12px; color:var(--navy); font-weight:600;">Lihat peta</summary>
                    <div style="margin-top:10px; display:flex; flex-direction:column; gap:12px; min-width:260px; max-width:340px;">
                      <?php $__currentLoopData = ['masuk' => 'Lokasi Masuk', 'pulang' => 'Lokasi Pulang']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tipe => $labelLokasi): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php if($r->{"lat_$tipe"} && $r->{"lng_$tipe"}): ?>
                          <div>
                            <div style="font-size:11px; font-weight:600; color:var(--ink-soft); margin-bottom:4px;">
                              <?php echo e($labelLokasi); ?> <?php if($r->{"alamat_$tipe"}): ?> &middot; <?php echo e($r->{"alamat_$tipe"}); ?> <?php endif; ?>
                            </div>
                            <iframe src="https://www.google.com/maps?q=<?php echo e($r->{"lat_$tipe"}); ?>,<?php echo e($r->{"lng_$tipe"}); ?>&output=embed" style="width:100%; height:200px; border:0; border-radius:10px;" loading="lazy"></iframe>
                            <a href="<?php echo e($r->{"link_maps_$tipe"}); ?>" target="_blank" style="font-size:11.5px; color:var(--navy);">Buka di Google Maps ↗</a>
                          </div>
                        <?php endif; ?>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                  </details>
                <?php else: ?>
                  <span style="font-size:11.5px; color:var(--ink-soft);">—</span>
                <?php endif; ?>
              </td>
              <td class="col-fit"><a href="<?php echo e(route('absensi.detail', $r)); ?>" style="font-size:12px; color:var(--navy); font-weight:600;">Lihat →</a></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px;"><?php echo e($riwayat->links()); ?></div>
  <?php endif; ?>
</div>

<a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-outline">← Kembali ke Kelola ASN</a>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Downloads/PL/merged/resources/views/absensi/asn_detail.blade.php ENDPATH**/ ?>