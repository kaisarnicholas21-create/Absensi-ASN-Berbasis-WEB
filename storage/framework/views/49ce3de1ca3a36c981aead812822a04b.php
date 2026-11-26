<?php $__env->startSection('title', 'Tambah Akun ASN'); ?>

<?php $__env->startSection('content'); ?>

<div class="card">
  <h2>Tambah Akun ASN Baru</h2>

  <form class="stack" action="<?php echo e(route('admin.users.store')); ?>" method="POST">
    <?php echo csrf_field(); ?>

    <label for="name">Nama Lengkap *</label>
    <input type="text" id="name" name="name" value="<?php echo e(old('name')); ?>">
    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label for="nip">NIP</label>
    <input type="text" id="nip" name="nip" value="<?php echo e(old('nip')); ?>" placeholder="mis. 199001012015011002">
    <?php $__errorArgs = ['nip'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label for="jabatan">Jabatan</label>
    <input type="text" id="jabatan" name="jabatan" value="<?php echo e(old('jabatan')); ?>" placeholder="mis. Staf TU Penyuratan">
    <?php $__errorArgs = ['jabatan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label for="email">Email *</label>
    <input type="email" id="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="mis. nama@kapuslapbinkuhan.mil.id">
    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label for="password">Kata Sandi Awal *</label>
    <input type="text" id="password" name="password" placeholder="minimal 6 karakter">
    <div style="font-size:11.5px; color:var(--ink-soft); margin-top:4px;">ASN bisa memakai kata sandi ini untuk login pertama kali.</div>
    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <label for="role">Role *</label>
    <select id="role" name="role">
      <option value="asn" <?php echo e(old('role')=='asn' ? 'selected' : ''); ?>>ASN (staf biasa)</option>
      <option value="admin" <?php echo e(old('role')=='admin' ? 'selected' : ''); ?>>Admin</option>
    </select>
    <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="field-error"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

    <div class="form-actions">
      <button type="submit" class="btn btn-primary">Simpan</button>
      <a href="<?php echo e(route('admin.users.index')); ?>" class="btn btn-outline">Batal</a>
    </div>
  </form>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Documents/absensi-asn-kapuslapbinkuhan/resources/views/admin/users/create.blade.php ENDPATH**/ ?>