<?php if($paginator->hasPages()): ?>
<nav aria-label="Pagination">
    <ul class="pagination">
        <li class="page-item <?php echo e($paginator->onFirstPage() ? 'disabled' : ''); ?>"><a class="page-link" href="<?php echo e($paginator->previousPageUrl() ?? '#'); ?>" aria-label="Previous"><i class="fa-solid fa-chevron-left"></i></a></li>
        <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php if(is_string($element)): ?>
                <li class="page-item disabled"><span class="page-link">…</span></li>
            <?php endif; ?>
            <?php if(is_array($element)): ?>
                <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="page-item <?php echo e($page == $paginator->currentPage() ? 'active' : ''); ?>"><a class="page-link" href="<?php echo e($url); ?>" <?php if($page == $paginator->currentPage()): ?> aria-current="page" <?php endif; ?>><?php echo e($page); ?></a></li>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <li class="page-item <?php echo e($paginator->hasMorePages() ? '' : 'disabled'); ?>"><a class="page-link" href="<?php echo e($paginator->nextPageUrl() ?? '#'); ?>" aria-label="Next"><i class="fa-solid fa-chevron-right"></i></a></li>
    </ul>
</nav>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/partials/pagination.blade.php ENDPATH**/ ?>