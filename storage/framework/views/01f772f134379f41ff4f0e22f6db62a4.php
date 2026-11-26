<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>

<div class="card">
  <h2>Hari Ini — <?php echo e(\Carbon\Carbon::today()->translatedFormat('l, d F Y')); ?></h2>
  <div class="sub"><?php echo e(auth()->user()->name); ?> <?php if(auth()->user()->nip): ?> · NIP <?php echo e(auth()->user()->nip); ?> <?php endif; ?></div>

  <div class="status-row">
    <div class="status-box <?php echo e($absensiHariIni && $absensiHariIni->jam_masuk ? 'done' : ''); ?>">
      <div class="label">Masuk</div>
      <div class="val mono"><?php echo e($absensiHariIni && $absensiHariIni->jam_masuk ? \Carbon\Carbon::parse($absensiHariIni->jam_masuk)->format('H:i') : '—'); ?></div>
    </div>
    <div class="status-box <?php echo e($absensiHariIni && $absensiHariIni->jam_pulang ? 'done' : ''); ?>">
      <div class="label">Pulang</div>
      <div class="val mono"><?php echo e($absensiHariIni && $absensiHariIni->jam_pulang ? \Carbon\Carbon::parse($absensiHariIni->jam_pulang)->format('H:i') : '—'); ?></div>
    </div>
  </div>

  <?php if($absensiHariIni): ?>
    <div style="margin-top:10px; display:flex; gap:6px; flex-wrap:wrap;">
      <?php if($absensiHariIni->status): ?>
        <span class="badge badge-<?php echo e($absensiHariIni->status); ?>"><?php echo e($absensiHariIni->status); ?></span>
      <?php endif; ?>
      <span class="badge badge-<?php echo e(strtolower($absensiHariIni->lokasi_kerja)); ?>"><?php echo e($absensiHariIni->lokasi_kerja); ?></span>
      <?php if($absensiHariIni->unit_kerja): ?>
        <span class="badge" style="background:#f1ede0; color:#5b6472;"><?php echo e($absensiHariIni->unit_kerja); ?></span>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<?php if(!$absensiHariIni || !$absensiHariIni->jam_masuk): ?>
  
  <div class="card">
    <h2>Presensi Masuk</h2>
    <div class="sub">Ambil foto selfie langsung dari kamera, lokasi akan tercatat otomatis.</div>

    <label style="font-size:12.5px; font-weight:600; color:var(--ink-soft); display:block; margin-bottom:6px;">Lokasi Kerja Hari Ini</label>
    <div style="display:flex; gap:8px; margin-bottom:14px;">
      <label style="flex:1; border:1px solid var(--line); border-radius:6px; padding:10px; text-align:center; font-size:13px; cursor:pointer;">
        <input type="radio" name="lokasi_kerja_pilih" value="WFH" checked style="margin-right:5px;"> WFH
      </label>
      <label style="flex:1; border:1px solid var(--line); border-radius:6px; padding:10px; text-align:center; font-size:13px; cursor:pointer;">
        <input type="radio" name="lokasi_kerja_pilih" value="WFO" style="margin-right:5px;"> WFO
      </label>
    </div>

    <label for="unitKerjaSelect" style="font-size:12.5px; font-weight:600; color:var(--ink-soft); display:block; margin-bottom:6px;">Unit Kerja</label>
    <select id="unitKerjaSelect" style="width:100%; padding:10px 11px; border:1px solid var(--line); border-radius:6px; font-size:13.5px; margin-bottom:14px; background:#fff;">
      <option value="">— Pilih unit kerja —</option>
      <?php $__currentLoopData = $daftarUnit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $induk => $subUnit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <optgroup label="<?php echo e($induk); ?>">
          <?php $__currentLoopData = $subUnit; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sub): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <option value="<?php echo e($sub); ?>"><?php echo e($sub); ?></option>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </optgroup>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </select>

    <div class="camera-wrap">
      <video id="videoMasuk" autoplay playsinline></video>
      <canvas id="canvasMasuk" style="display:none;"></canvas>
    </div>

    <button type="button" id="btnAmbilMasuk" class="btn btn-outline">📷 Ambil Foto</button>
    <button type="button" id="btnUlangMasuk" class="btn btn-outline" style="display:none;">↺ Ambil Ulang</button>

    <div id="lokasiStatusMasuk" class="sub" style="margin-top:10px;">📍 Lokasi belum diambil...</div>

    <form id="formMasuk" action="<?php echo e(route('absensi.masuk')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="lokasi_kerja" id="lokasiKerjaInput" value="WFH">
      <input type="hidden" name="unit_kerja" id="unitKerjaInput">
      <input type="hidden" name="foto" id="fotoMasukInput">
      <input type="hidden" name="lat" id="latMasukInput">
      <input type="hidden" name="lng" id="lngMasukInput">
      <button type="submit" id="btnSubmitMasuk" class="btn btn-primary" disabled>Kirim Presensi Masuk</button>
    </form>
  </div>

  <script>
    (function(){
      const video = document.getElementById('videoMasuk');
      const canvas = document.getElementById('canvasMasuk');
      const btnAmbil = document.getElementById('btnAmbilMasuk');
      const btnUlang = document.getElementById('btnUlangMasuk');
      const btnSubmit = document.getElementById('btnSubmitMasuk');
      const fotoInput = document.getElementById('fotoMasukInput');
      const latInput = document.getElementById('latMasukInput');
      const lngInput = document.getElementById('lngMasukInput');
      const lokasiStatus = document.getElementById('lokasiStatusMasuk');
      const lokasiKerjaInput = document.getElementById('lokasiKerjaInput');
      const unitKerjaSelect = document.getElementById('unitKerjaSelect');
      const unitKerjaInput = document.getElementById('unitKerjaInput');
      let stream = null;
      let hasFoto = false, hasLokasi = false;

      document.querySelectorAll('input[name="lokasi_kerja_pilih"]').forEach(r=>{
        r.addEventListener('change', e => lokasiKerjaInput.value = e.target.value);
      });

      unitKerjaSelect.addEventListener('change', e => unitKerjaInput.value = e.target.value);

      function checkReady(){
        btnSubmit.disabled = !(hasFoto && hasLokasi && unitKerjaInput.value);
      }
      unitKerjaSelect.addEventListener('change', checkReady);

      async function startCamera(){
        try{
          stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
          video.srcObject = stream;
        }catch(err){
          lokasiStatus.textContent = '⚠️ Tidak bisa akses kamera. Pastikan izin kamera diaktifkan di browser.';
        }
      }
      startCamera();

      function ambilLokasi(){
        if(!navigator.geolocation){
          lokasiStatus.textContent = '⚠️ Browser tidak mendukung GPS.';
          return;
        }
        lokasiStatus.textContent = '📍 Mengambil lokasi...';
        navigator.geolocation.getCurrentPosition(pos => {
          latInput.value = pos.coords.latitude;
          lngInput.value = pos.coords.longitude;
          hasLokasi = true;
          lokasiStatus.textContent = '📍 Lokasi berhasil diambil (' + pos.coords.latitude.toFixed(5) + ', ' + pos.coords.longitude.toFixed(5) + ')';
          checkReady();
        }, err => {
          lokasiStatus.textContent = '⚠️ Gagal ambil lokasi: ' + err.message + '. Pastikan izin lokasi diizinkan.';
        }, { enableHighAccuracy:true, timeout:10000 });
      }
      ambilLokasi();

      btnAmbil.addEventListener('click', () => {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        fotoInput.value = canvas.toDataURL('image/jpeg', 0.85);
        hasFoto = true;

        video.style.display = 'none';
        canvas.style.display = 'block';
        btnAmbil.style.display = 'none';
        btnUlang.style.display = 'block';
        if(stream) stream.getTracks().forEach(t => t.stop());
        checkReady();
      });

      btnUlang.addEventListener('click', () => {
        video.style.display = 'block';
        canvas.style.display = 'none';
        btnAmbil.style.display = 'block';
        btnUlang.style.display = 'none';
        hasFoto = false;
        checkReady();
        startCamera();
      });
    })();
  </script>

<?php elseif(!$absensiHariIni->jam_pulang): ?>
  
  <div class="card">
    <h2>Presensi Pulang</h2>
    <div class="sub">Ambil foto selfie untuk konfirmasi jam pulang.</div>

    <div class="camera-wrap">
      <video id="videoPulang" autoplay playsinline></video>
      <canvas id="canvasPulang" style="display:none;"></canvas>
    </div>

    <button type="button" id="btnAmbilPulang" class="btn btn-outline">📷 Ambil Foto</button>
    <button type="button" id="btnUlangPulang" class="btn btn-outline" style="display:none;">↺ Ambil Ulang</button>

    <div id="lokasiStatusPulang" class="sub" style="margin-top:10px;">📍 Lokasi belum diambil...</div>

    <form id="formPulang" action="<?php echo e(route('absensi.pulang')); ?>" method="POST">
      <?php echo csrf_field(); ?>
      <input type="hidden" name="foto" id="fotoPulangInput">
      <input type="hidden" name="lat" id="latPulangInput">
      <input type="hidden" name="lng" id="lngPulangInput">
      <button type="submit" id="btnSubmitPulang" class="btn btn-maroon" disabled>Kirim Presensi Pulang</button>
    </form>
  </div>

  <script>
    (function(){
      const video = document.getElementById('videoPulang');
      const canvas = document.getElementById('canvasPulang');
      const btnAmbil = document.getElementById('btnAmbilPulang');
      const btnUlang = document.getElementById('btnUlangPulang');
      const btnSubmit = document.getElementById('btnSubmitPulang');
      const fotoInput = document.getElementById('fotoPulangInput');
      const latInput = document.getElementById('latPulangInput');
      const lngInput = document.getElementById('lngPulangInput');
      const lokasiStatus = document.getElementById('lokasiStatusPulang');
      let stream = null;
      let hasFoto = false, hasLokasi = false;

      function checkReady(){ btnSubmit.disabled = !(hasFoto && hasLokasi); }

      async function startCamera(){
        try{
          stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
          video.srcObject = stream;
        }catch(err){
          lokasiStatus.textContent = '⚠️ Tidak bisa akses kamera.';
        }
      }
      startCamera();

      navigator.geolocation.getCurrentPosition(pos => {
        latInput.value = pos.coords.latitude;
        lngInput.value = pos.coords.longitude;
        hasLokasi = true;
        lokasiStatus.textContent = '📍 Lokasi berhasil diambil.';
        checkReady();
      }, err => { lokasiStatus.textContent = '⚠️ Gagal ambil lokasi: ' + err.message; }, { enableHighAccuracy:true, timeout:10000 });

      btnAmbil.addEventListener('click', () => {
        canvas.width = video.videoWidth; canvas.height = video.videoHeight;
        canvas.getContext('2d').drawImage(video, 0, 0);
        fotoInput.value = canvas.toDataURL('image/jpeg', 0.85);
        hasFoto = true;
        video.style.display='none'; canvas.style.display='block';
        btnAmbil.style.display='none'; btnUlang.style.display='block';
        if(stream) stream.getTracks().forEach(t=>t.stop());
        checkReady();
      });

      btnUlang.addEventListener('click', () => {
        video.style.display='block'; canvas.style.display='none';
        btnAmbil.style.display='block'; btnUlang.style.display='none';
        hasFoto = false; checkReady(); startCamera();
      });
    })();
  </script>

<?php else: ?>
  <div class="card">
    <div class="empty-state">✅ Presensi hari ini sudah lengkap (masuk & pulang). Sampai jumpa besok!</div>
  </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Documents/absensi-asn-kapuslapbinkuhan/resources/views/absensi/beranda.blade.php ENDPATH**/ ?>