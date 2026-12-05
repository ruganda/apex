<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['order']));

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

foreach (array_filter((['order']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $stages = \App\Enums\OrderStage::pipeline();
    $cur = $order->stage;
    $stageActs = $order->activities->where('type', 'stage')->sortBy('id');
    $whenFor = fn ($s) => $stageActs->last(fn ($a) => str_contains($a->body, 'to '.$s->label()))?->created_at;
?>
<?php if($cur === \App\Enums\OrderStage::Cancelled): ?>
    <div class="callout danger">This order was cancelled <?php echo e($order->cancelled_at?->format('j M Y')); ?>.</div>
<?php else: ?>
<div class="rail" role="list" aria-label="Production stages">
    <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $state = $s->position() < $cur->position() ? 'done' : ($s === $cur ? ($cur === \App\Enums\OrderStage::Delivered ? 'done' : 'current') : '');
            $label = $s === \App\Enums\OrderStage::Design ? 'Order placed' : $s->label();
            $when = $s === \App\Enums\OrderStage::Design ? $order->created_at : ($state ? $whenFor($s) : null);
        ?>
        <div class="step <?php echo e($state); ?>" role="listitem" <?php if($s === $cur): ?> aria-current="step" <?php endif; ?>>
            <div class="name"><?php echo e($label); ?></div>
            <div class="when">
                <?php if($when): ?> <?php echo e($when->format('d M')); ?>

                <?php elseif($s === \App\Enums\OrderStage::Delivered): ?> due <?php echo e($order->due_date->format('d M')); ?>

                <?php else: ?> — <?php endif; ?>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/components/rail.blade.php ENDPATH**/ ?>