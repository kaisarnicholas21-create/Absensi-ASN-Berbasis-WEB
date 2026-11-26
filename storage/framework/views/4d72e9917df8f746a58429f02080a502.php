<?php if($paginator->hasPages()): ?>
  <nav style="display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; font-size:12.5px;">
    <div style="color:var(--ink-soft);">
      Menampilkan <?php echo e($paginator->firstItem()); ?>–<?php echo e($paginator->lastItem()); ?> dari <?php echo e($paginator->total()); ?> data
    </div>

    <div style="display:flex; align-items:center; gap:4px; flex-wrap:wrap;">
      
      <?php if($paginator->onFirstPage()): ?>
        <span style="padding:6px 12px; border:1px solid var(--line); border-radius:8px; color:var(--ink-soft);">‹ Sebelumnya</span>
      <?php else: ?>
        <a href="<?php echo e($paginator->previousPageUrl()); ?>" style="padding:6px 12px; border:1px solid var(--line); border-radius:8px; color:var(--ink); text-decoration:none;">‹ Sebelumnya</a>
      <?php endif; ?>

      
      <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(is_string($element)): ?>
          <span style="padding:6px 8px; color:var(--ink-soft);"><?php echo e($element); ?></span>
        <?php endif; ?>

        <?php if(is_array($element)): ?>
          <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if($page == $paginator->currentPage()): ?>
              <span style="padding:6px 11px; border-radius:8px; background:var(--ink); color:#fff; font-weight:600;"><?php echo e($page); ?></span>
            <?php else: ?>
              <a href="<?php echo e($url); ?>" style="padding:6px 11px; border:1px solid var(--line); border-radius:8px; color:var(--ink); text-decoration:none;"><?php echo e($page); ?></a>
            <?php endif; ?>
          <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endif; ?>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

      
      <?php if($paginator->hasMorePages()): ?>
        <a href="<?php echo e($paginator->nextPageUrl()); ?>" style="padding:6px 12px; border:1px solid var(--line); border-radius:8px; color:var(--ink); text-decoration:none;">Berikutnya ›</a>
      <?php else: ?>
        <span style="padding:6px 12px; border:1px solid var(--line); border-radius:8px; color:var(--ink-soft);">Berikutnya ›</span>
      <?php endif; ?>
    </div>
  </nav>
<?php endif; ?>
<?php /**PATH /Users/macbook/Downloads/PL/merged/resources/views/vendor/pagination/custom.blade.php ENDPATH**/ ?>