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
  <h2>Rekap per Unit Kerja — <?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')); ?></h2>

  <?php if($rekapUnit->isEmpty()): ?>
    <div class="empty-state">Belum ada yang presensi pada tanggal ini.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table tbl-scroll">
        <thead>
          <tr><th>Unit Kerja</th><th class="col-fit">Total</th><th class="col-fit">Hadir</th><th class="col-fit">Terlambat</th><th class="col-fit">WFH</th><th class="col-fit">WFO</th></tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $rekapUnit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td style="font-size:12px;"><?php echo e($r['unit']); ?></td>
              <td class="col-fit mono"><?php echo e($r['total']); ?></td>
              <td class="col-fit mono"><?php echo e($r['hadir']); ?></td>
              <td class="col-fit mono"><?php echo e($r['terlambat']); ?></td>
              <td class="col-fit mono"><?php echo e($r['wfh']); ?></td>
              <td class="col-fit mono"><?php echo e($r['wfo']); ?></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>

    <?php
      // Kategori yang ditampilkan pada panel "lihat nama" di bawah tiap unit.
      $kategoriRekap = [
        ['key' => 'hadir', 'label' => 'Hadir', 'badge' => 'badge-hadir'],
        ['key' => 'terlambat', 'label' => 'Terlambat', 'badge' => 'badge-terlambat'],
        ['key' => 'wfh', 'label' => 'WFH', 'badge' => 'badge-wfh'],
        ['key' => 'wfo', 'label' => 'WFO', 'badge' => 'badge-wfo'],
      ];
    ?>

    <details style="margin-top:14px;" id="detailRincianUnit">
      <summary style="cursor:pointer; font-size:13px; font-weight:600; color:var(--ink);">
        Lihat rincian nama per unit (<?php echo e($rekapUnit->count()); ?> unit)
      </summary>
      <input type="text" id="cariUnitRincian" placeholder="Cari unit kerja..."
             style="width:100%; margin-top:12px; padding:9px 12px; border:1px solid var(--line); border-radius:10px; font-size:13px;">
      <div style="margin-top:12px; display:flex; flex-direction:column; gap:8px;" id="daftarRincianUnit">
        <?php $__currentLoopData = $rekapUnit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <details class="item-rincian-unit" style="border:1px solid var(--line); border-radius:12px; padding:10px 14px;">
            <summary style="cursor:pointer; font-size:12.5px; font-weight:600; color:var(--ink);">
              <?php echo e($r['unit']); ?> <span style="color:var(--ink-soft); font-weight:400;">— lihat nama</span>
            </summary>
            <div style="margin-top:10px; display:flex; flex-direction:column; gap:10px;">
              <?php $__currentLoopData = $kategoriRekap; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $kat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div>
                  <div style="font-size:10.5px; text-transform:uppercase; letter-spacing:.05em; color:var(--ink-soft); font-family:'IBM Plex Mono',monospace; margin-bottom:4px;">
                    <?php echo e($kat['label']); ?> (<?php echo e($r[$kat['key']]); ?>)
                  </div>
                  <?php if($r['nama_' . $kat['key']]->isEmpty()): ?>
                    <div style="font-size:12px; color:var(--ink-soft);">—</div>
                  <?php else: ?>
                    <div style="display:flex; flex-wrap:wrap; gap:6px;">
                      <?php $__currentLoopData = $r['nama_' . $kat['key']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e(route('absensi.asn', $n['id'])); ?>" class="badge <?php echo e($kat['badge']); ?>" style="text-decoration:none;"><?php echo e($n['name']); ?></a>
                      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
          </details>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </div>
    </details>

    <script>
      document.getElementById('cariUnitRincian').addEventListener('input', function(e){
        var kata = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#daftarRincianUnit .item-rincian-unit').forEach(function(item){
          var namaUnit = item.querySelector('summary').textContent.toLowerCase();
          item.style.display = namaUnit.includes(kata) ? '' : 'none';
        });
      });
    </script>
  <?php endif; ?>
</div>

<div class="card">
  <h2>Detail Kehadiran — <?php echo e(\Carbon\Carbon::parse($tanggal)->translatedFormat('d F Y')); ?></h2>

  <?php if($absensiHariItu->isEmpty()): ?>
    <div class="empty-state">Belum ada yang presensi pada tanggal ini.</div>
  <?php else: ?>
    <div class="table-wrap">
      <table class="data-table tbl-scroll">
        <thead>
          <tr><th class="col-fit">Nama</th><th>Unit</th><th class="col-fit">Masuk</th><th class="col-fit">Lokasi</th><th class="col-fit">Status</th><th class="col-fit"></th></tr>
        </thead>
        <tbody>
          <?php $__currentLoopData = $absensiHariItu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
              <td><a href="<?php echo e(route('absensi.asn', $a->user)); ?>" style="color:var(--ink); font-weight:600; text-decoration:none;"><?php echo e($a->user->name); ?></a></td>
              <td style="font-size:11.5px; color:var(--ink-soft);"><?php echo e($a->unit_kerja ?? '—'); ?></td>
              <td class="col-fit mono"><?php echo e($a->jam_masuk ? \Carbon\Carbon::parse($a->jam_masuk)->format('H:i') : '—'); ?></td>
              <td class="col-fit"><span class="badge badge-<?php echo e(strtolower($a->lokasi_kerja)); ?>"><?php echo e($a->lokasi_kerja); ?></span></td>
              <td class="col-fit"><?php if($a->status): ?><span class="badge badge-<?php echo e($a->status); ?>"><?php echo e($a->status); ?></span><?php endif; ?></td>
              <td class="col-fit"><a href="<?php echo e(route('absensi.detail', $a)); ?>" style="font-size:12px; color:var(--navy); font-weight:600;">Lihat →</a></td>
            </tr>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </tbody>
      </table>
    </div>
    <div style="margin-top:14px;"><?php echo e($absensiHariItu->links()); ?></div>
  <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Downloads/PL/merged/resources/views/absensi/dashboard.blade.php ENDPATH**/ ?>