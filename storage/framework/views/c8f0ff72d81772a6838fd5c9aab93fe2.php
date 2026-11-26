<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('content'); ?>

<div class="card">
  <h2>Hari Ini - <?php echo e(\Carbon\Carbon::today()->locale('id')->translatedFormat('l, d F Y')); ?></h2>
  <div class="sub"><?php echo e(auth()->user()->name); ?> <?php if(auth()->user()->nip): ?> · NIP <?php echo e(auth()->user()->nip); ?> <?php endif; ?></div>
  <div class="sub" style="margin-top:2px;">Unit Kerja: <strong><?php echo e(auth()->user()->unit_kerja ?? 'Belum diatur'); ?></strong></div>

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
    <div style="margin-top:12px; display:flex; gap:6px; flex-wrap:wrap;">
      <?php if($absensiHariIni->status): ?>
        <span class="badge badge-<?php echo e($absensiHariIni->status); ?>"><?php echo e($absensiHariIni->status); ?></span>
      <?php endif; ?>
      <span class="badge badge-<?php echo e(strtolower($absensiHariIni->lokasi_kerja)); ?>"><?php echo e($absensiHariIni->lokasi_kerja); ?></span>
      <?php if($absensiHariIni->unit_kerja): ?>
        <span class="badge" style="background:#f3ede0; color:#6b5c56;"><?php echo e($absensiHariIni->unit_kerja); ?></span>
      <?php endif; ?>
    </div>
  <?php endif; ?>
</div>

<?php if(!auth()->user()->unit_kerja): ?>
  <div class="card">
    <div class="empty-state">⚠️ Unit kerja untuk akunmu belum diatur oleh admin. Hubungi admin agar bisa mulai presensi.</div>
  </div>
<?php elseif(!$absensiHariIni || !$absensiHariIni->jam_masuk): ?>
  
  <div class="card">
    <h2>Presensi Masuk</h2>
    <div class="sub">Ambil foto selfie langsung dari kamera, lokasi akan tercatat otomatis.</div>

    
    <div class="scroll-only">

      <label style="margin-top:16px;">Lokasi Kerja Hari Ini</label>
      <div class="choice-row">
        <label class="choice-box" id="boxWFH">
          <input type="radio" name="lokasi_kerja_pilih" value="WFH" checked> WFH
        </label>
        <label class="choice-box" id="boxWFO">
          <input type="radio" name="lokasi_kerja_pilih" value="WFO"> WFO
        </label>
      </div>

      <label>Unit Kerja</label>
      <div style="padding:11px 14px; border:1px solid var(--line); border-radius:12px; font-size:13.5px; background:#faf7f0; color:var(--ink);">
        <?php echo e(auth()->user()->unit_kerja); ?>

      </div>

      <div class="camera-box" id="cameraBoxMasuk">
        <div class="camera-placeholder" id="placeholderMasuk">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 3l18 18"/>
            <path d="M10.5 6H7l-2 2H4a2 2 0 00-2 2v9a2 2 0 002 2h13a2 2 0 001.4-.6M17 6h1a2 2 0 012 2v9a2 2 0 01-.4 1.2"/>
            <circle cx="12" cy="13" r="3.2"/>
          </svg>
        </div>
        <video id="videoMasuk" autoplay playsinline style="display:none;"></video>
        <canvas id="canvasMasuk" style="display:none;"></canvas>
      </div>

      <button type="button" id="btnAmbilMasuk" class="btn btn-primary">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
        Ambil Foto
      </button>
      <button type="button" id="btnUlangMasuk" class="btn btn-outline" style="display:none;">↺ Ambil Ulang</button>

      <div class="lokasi-info" id="lokasiInfoMasuk">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        <span id="lokasiTextMasuk">Lokasi belum diambil...</span>
      </div>

      <form id="formMasuk" action="<?php echo e(route('absensi.masuk')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="lokasi_kerja" id="lokasiKerjaInput" value="WFH">
        <input type="hidden" name="foto" id="fotoMasukInput">
        <input type="hidden" name="lat" id="latMasukInput">
        <input type="hidden" name="lng" id="lngMasukInput">
        <input type="hidden" name="alamat" id="alamatMasukInput">
        <button type="submit" id="btnSubmitMasuk" class="btn btn-primary" disabled>Kirim Presensi Masuk</button>
      </form>

    </div>
  </div>

  <script>
    (function(){
      const video = document.getElementById('videoMasuk');
      const canvas = document.getElementById('canvasMasuk');
      const placeholder = document.getElementById('placeholderMasuk');
      const btnAmbil = document.getElementById('btnAmbilMasuk');
      const btnUlang = document.getElementById('btnUlangMasuk');
      const btnSubmit = document.getElementById('btnSubmitMasuk');
      const fotoInput = document.getElementById('fotoMasukInput');
      const latInput = document.getElementById('latMasukInput');
      const lngInput = document.getElementById('lngMasukInput');
      const alamatInput = document.getElementById('alamatMasukInput');
      const lokasiText = document.getElementById('lokasiTextMasuk');
      const lokasiKerjaInput = document.getElementById('lokasiKerjaInput');
      const boxWFH = document.getElementById('boxWFH');
      const boxWFO = document.getElementById('boxWFO');
      let stream = null;
      let hasFoto = false, hasLokasi = false;

      function syncChoiceStyle(){
        boxWFH.classList.toggle('selected', document.querySelector('input[name="lokasi_kerja_pilih"]:checked').value === 'WFH');
        boxWFO.classList.toggle('selected', document.querySelector('input[name="lokasi_kerja_pilih"]:checked').value === 'WFO');
      }
      syncChoiceStyle();
      document.querySelectorAll('input[name="lokasi_kerja_pilih"]').forEach(r=>{
        r.addEventListener('change', e => { lokasiKerjaInput.value = e.target.value; syncChoiceStyle(); });
      });

      function checkReady(){
        btnSubmit.disabled = !(hasFoto && hasLokasi);
      }

      async function startCamera(){
        try{
          stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
          video.srcObject = stream;
          video.style.display = 'block';
          placeholder.style.display = 'none';
        }catch(err){
          lokasiText.textContent = 'Tidak bisa akses kamera. Aktifkan izin kamera di browser.';
        }
      }
      startCamera();

      function ambilLokasi(){
        if(!navigator.geolocation){
          lokasiText.textContent = 'Browser tidak mendukung GPS.';
          return;
        }
        lokasiText.textContent = 'Mengambil lokasi...';
        navigator.geolocation.getCurrentPosition(async pos => {
          latInput.value = pos.coords.latitude;
          lngInput.value = pos.coords.longitude;
          hasLokasi = true;
          lokasiText.textContent = 'Lokasi berhasil diambil, mencari alamat...';
          checkReady();
          try{
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${pos.coords.latitude}&lon=${pos.coords.longitude}`);
            const data = await res.json();
            const alamat = data && data.display_name ? data.display_name : null;
            if(alamat){
              alamatInput.value = alamat;
              lokasiText.textContent = alamat;
            } else {
              lokasiText.textContent = `${pos.coords.latitude.toFixed(5)}, ${pos.coords.longitude.toFixed(5)}`;
            }
          }catch(e){
            lokasiText.textContent = `${pos.coords.latitude.toFixed(5)}, ${pos.coords.longitude.toFixed(5)}`;
          }
        }, err => {
          lokasiText.textContent = 'Gagal ambil lokasi: ' + err.message;
        }, { enableHighAccuracy:true, timeout:10000 });
      }
      ambilLokasi();

      btnAmbil.addEventListener('click', () => {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        // ambil gambar langsung dari video asli (bukan dari tampilan preview
        // yang di-mirror), biar orientasi fotonya gak kebalik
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
        canvas.style.display = 'none';
        btnAmbil.style.display = 'flex';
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

    <div class="scroll-only">

      <div class="camera-box" id="cameraBoxPulang" style="margin-top:16px;">
        <div class="camera-placeholder" id="placeholderPulang">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 3l18 18"/>
            <path d="M10.5 6H7l-2 2H4a2 2 0 00-2 2v9a2 2 0 002 2h13a2 2 0 001.4-.6M17 6h1a2 2 0 012 2v9a2 2 0 01-.4 1.2"/>
            <circle cx="12" cy="13" r="3.2"/>
          </svg>
        </div>
        <video id="videoPulang" autoplay playsinline style="display:none;"></video>
        <canvas id="canvasPulang" style="display:none;"></canvas>
      </div>

      <button type="button" id="btnAmbilPulang" class="btn btn-primary">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M23 19a2 2 0 01-2 2H3a2 2 0 01-2-2V8a2 2 0 012-2h4l2-3h6l2 3h4a2 2 0 012 2z"/><circle cx="12" cy="13" r="4"/></svg>
        Ambil Foto
      </button>
      <button type="button" id="btnUlangPulang" class="btn btn-outline" style="display:none;">↺ Ambil Ulang</button>

      <div class="lokasi-info" id="lokasiInfoPulang">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0118 0z"/><circle cx="12" cy="10" r="3"/></svg>
        <span id="lokasiTextPulang">Lokasi belum diambil...</span>
      </div>

      <form id="formPulang" action="<?php echo e(route('absensi.pulang')); ?>" method="POST">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="foto" id="fotoPulangInput">
        <input type="hidden" name="lat" id="latPulangInput">
        <input type="hidden" name="lng" id="lngPulangInput">
        <input type="hidden" name="alamat" id="alamatPulangInput">
        <button type="submit" id="btnSubmitPulang" class="btn btn-primary" disabled>Kirim Presensi Pulang</button>
      </form>

    </div>
  </div>

  <script>
    (function(){
      const video = document.getElementById('videoPulang');
      const canvas = document.getElementById('canvasPulang');
      const placeholder = document.getElementById('placeholderPulang');
      const btnAmbil = document.getElementById('btnAmbilPulang');
      const btnUlang = document.getElementById('btnUlangPulang');
      const btnSubmit = document.getElementById('btnSubmitPulang');
      const fotoInput = document.getElementById('fotoPulangInput');
      const latInput = document.getElementById('latPulangInput');
      const lngInput = document.getElementById('lngPulangInput');
      const alamatInput = document.getElementById('alamatPulangInput');
      const lokasiText = document.getElementById('lokasiTextPulang');
      let stream = null;
      let hasFoto = false, hasLokasi = false;

      function checkReady(){
        btnSubmit.disabled = !(hasFoto && hasLokasi);
      }

      async function startCamera(){
        try{
          stream = await navigator.mediaDevices.getUserMedia({ video: { facingMode: 'user' }, audio: false });
          video.srcObject = stream;
          video.style.display = 'block';
          placeholder.style.display = 'none';
        }catch(err){
          lokasiText.textContent = 'Tidak bisa akses kamera.';
        }
      }
      startCamera();

      function ambilLokasi(){
        navigator.geolocation.getCurrentPosition(async pos => {
          latInput.value = pos.coords.latitude;
          lngInput.value = pos.coords.longitude;
          hasLokasi = true;
          lokasiText.textContent = 'Lokasi berhasil diambil, mencari alamat...';
          checkReady();
          try{
            const res = await fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${pos.coords.latitude}&lon=${pos.coords.longitude}`);
            const data = await res.json();
            const alamat = data && data.display_name ? data.display_name : null;
            if(alamat){
              alamatInput.value = alamat;
              lokasiText.textContent = alamat;
            } else {
              lokasiText.textContent = `${pos.coords.latitude.toFixed(5)}, ${pos.coords.longitude.toFixed(5)}`;
            }
          }catch(e){
            lokasiText.textContent = `${pos.coords.latitude.toFixed(5)}, ${pos.coords.longitude.toFixed(5)}`;
          }
        }, err => {
          lokasiText.textContent = 'Gagal ambil lokasi: ' + err.message;
        }, { enableHighAccuracy:true, timeout:10000 });
      }
      ambilLokasi();

      btnAmbil.addEventListener('click', () => {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        // ambil gambar langsung dari video asli (bukan dari tampilan preview
        // yang di-mirror), biar orientasi fotonya gak kebalik
        canvas.getContext('2d').drawImage(video, 0, 0);
        fotoInput.value = canvas.toDataURL('image/jpeg', 0.85);
        hasFoto = true;

        canvas.style.display = 'block';
        btnAmbil.style.display = 'none';
        btnUlang.style.display = 'block';
        if(stream) stream.getTracks().forEach(t => t.stop());
        checkReady();
      });

      btnUlang.addEventListener('click', () => {
        canvas.style.display = 'none';
        btnAmbil.style.display = 'flex';
        btnUlang.style.display = 'none';
        hasFoto = false;
        checkReady();
        startCamera();
      });
    })();
  </script>

<?php else: ?>
  <div class="card">
    <div class="empty-state">✅ Presensi hari ini sudah lengkap (masuk & pulang). Sampai jumpa besok!</div>
  </div>
<?php endif; ?>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Downloads/PL/merged/resources/views/absensi/beranda.blade.php ENDPATH**/ ?>