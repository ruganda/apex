
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['values' => [], 'label' => '']));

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

foreach (array_filter((['values' => [], 'label' => '']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<?php
    $vals = array_values($values);
    $n = count($vals);
    $w = 120; $h = 30; $pad = 3;
    $max = max(1, ...($vals ?: [0]));
    $pts = collect($vals)->map(fn ($v, $i) => [
        round($n > 1 ? $i / ($n - 1) * $w : $w, 1),
        round($h - $pad - ($v / $max) * ($h - 2 * $pad), 1),
    ]);
    $line = $pts->map(fn ($p) => $p[0].','.$p[1])->implode(' ');
    $last = $pts->last();
    $gid = 'sg'.substr(md5($label.$line), 0, 6);
?>
<?php if($n > 1): ?>
<svg <?php echo e($attributes->merge(['class' => 'spark'])); ?> viewBox="0 0 <?php echo e($w); ?> <?php echo e($h); ?>" role="img" aria-label="<?php echo e($label); ?>">
    <title><?php echo e($label); ?></title>
    <defs><linearGradient id="<?php echo e($gid); ?>" x1="0" x2="0" y1="0" y2="1"><stop offset="0" style="stop-color:var(--accent);stop-opacity:.28"/><stop offset="1" style="stop-color:var(--accent);stop-opacity:0"/></linearGradient></defs>
    <polygon points="0,<?php echo e($h); ?> <?php echo e($line); ?> <?php echo e($w); ?>,<?php echo e($h); ?>" fill="url(#<?php echo e($gid); ?>)"/>
    <polyline points="<?php echo e($line); ?>" class="spark-line" vector-effect="non-scaling-stroke"/>
    <circle cx="<?php echo e($last[0]); ?>" cy="<?php echo e($last[1]); ?>" r="2.5" class="spark-dot" vector-effect="non-scaling-stroke"/>
</svg>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/components/spark.blade.php ENDPATH**/ ?>