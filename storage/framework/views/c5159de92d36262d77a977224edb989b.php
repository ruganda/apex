
<div class="dropdown">
    <button type="button" class="icon-btn accent-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Accent color" title="Accent color"><i class="fa-solid fa-palette"></i></button>
    <ul class="dropdown-menu dropdown-menu-end accent-menu">
        <li><span class="dropdown-header eyebrow px-2">Accent color</span></li>
        <?php $__currentLoopData = ['green' => 'Workshop green', 'walnut' => 'Walnut', 'brass' => 'Brass']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <li><button type="button" class="dropdown-item" data-accent-set="<?php echo e($key); ?>"><span class="accent-dot <?php echo e($key); ?>"></span><?php echo e($label); ?><i class="fa-solid fa-check"></i></button></li>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </ul>
</div>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/partials/accent-picker.blade.php ENDPATH**/ ?>