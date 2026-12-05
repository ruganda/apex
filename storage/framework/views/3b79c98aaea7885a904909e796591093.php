<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['paginator', 'noun' => 'results']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['paginator', 'noun' => 'results']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php if($paginator->total() > 0): ?>
<div class="pager">
    <span>Showing <span class="mono"><?php echo e($paginator->firstItem()); ?>–<?php echo e($paginator->lastItem()); ?></span> of <span class="mono"><?php echo e($paginator->total()); ?></span> <?php echo e($noun); ?></span>
    <?php echo e($paginator->onEachSide(1)->links('partials.pagination')); ?>

</div>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/components/pager.blade.php ENDPATH**/ ?>