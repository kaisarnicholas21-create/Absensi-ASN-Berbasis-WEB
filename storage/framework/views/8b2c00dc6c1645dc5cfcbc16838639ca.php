<?php $__env->startSection('title', 'Kelola ASN'); ?>

<?php $__env->startSection('content'); ?>

<div class="card">
  <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:4px;">
    <h2>Kelola Akun ASN</h2>
    <a href="<?php echo e(route('admin.users.create')); ?>" class="btn btn-primary btn-sm">+ Tambah</a>
  </div>
  <div class="sub">Total <?php echo e($users->count()); ?> akun terdaftar</div>

  <div class="table-wrap">
    <table class="data-table tbl-scroll">
      <thead>
        <tr><th>Nama</th><th>Unit Kerja</th><th class="col-fit">NIP</th><th class="col-fit">Role</th><th class="col-fit"></th></tr>
      </thead>
      <tbody>
        <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
          <tr>
            <td>
              <div style="font-weight:600;"><?php echo e($u->name); ?></div>
              <div style="font-size:11px; color:var(--ink-soft);"><?php echo e($u->email); ?></div>
            </td>
            <td style="font-size:11.5px; color:var(--ink-soft);"><?php echo e($u->unit_kerja ?? '—'); ?></td>
            <td class="col-fit mono" style="font-size:11.5px;"><?php echo e($u->nip ?? '—'); ?></td>
            <td class="col-fit"><span class="badge badge-<?php echo e($u->role); ?>"><?php echo e($u->role); ?></span></td>
            <td class="col-fit col-actions">
              <div style="display:flex; flex-wrap:wrap; gap:6px; align-items:center;">
                <a href="<?php echo e(route('absensi.asn', $u)); ?>" class="btn btn-outline btn-sm">Riwayat</a>
                <a href="<?php echo e(route('admin.users.edit', $u)); ?>" class="btn btn-outline btn-sm">Edit</a>
                <?php if($u->id !== auth()->id()): ?>
                  <form action="<?php echo e(route('admin.users.destroy', $u)); ?>" method="POST" style="display:inline;" onsubmit="return confirm('Hapus akun <?php echo e($u->name); ?>?');">
                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger-sm">Hapus</button>
                  </form>
                <?php endif; ?>
              </div>
            </td>
          </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      </tbody>
    </table>
  </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH /Users/macbook/Downloads/merged 2/resources/views/admin/users/index.blade.php ENDPATH**/ ?>