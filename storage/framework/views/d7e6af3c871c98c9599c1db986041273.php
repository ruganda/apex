
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['art' => 'drawer', 'title' => null, 'compact' => false]));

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

foreach (array_filter((['art' => 'drawer', 'title' => null, 'compact' => false]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<div <?php echo e($attributes->merge(['class' => 'empty-state'.($compact ? ' compact' : '')])); ?>>
    <svg class="empty-art" viewBox="0 0 120 80" aria-hidden="true">
        <?php switch($art):
            case ('bench'): ?>
                
                <rect class="ln" x="14" y="34" width="92" height="7" rx="1.5"/><path class="ln" d="M20 41v30M100 41v30M20 60h80"/>
                <path class="ln" d="M58 34v-5h22l4 5M62 29l3-5h6"/><path class="ln soft" d="M38 30c3-6 9-6 9 0s-6 4-4 0"/>
                <path class="dim" d="M14 16h92M14 13v6M106 13v6"/>
                <?php break; ?>
            <?php case ('search'): ?>
                
                <rect class="ln" x="10" y="44" width="78" height="16" rx="2"/><path class="ln soft" d="M16 50c14-3 26 3 40 0s20-2 26 1M16 55c18 2 30-3 46 0"/>
                <circle class="ln" cx="74" cy="34" r="15"/><path class="ln" d="M85 45l14 14"/><path class="ln soft" d="M66 28a9 9 0 0 1 8-4"/>
                <path class="dim" d="M10 70h78M10 67v6M88 67v6"/>
                <?php break; ?>
            <?php case ('sheet'): ?>
                
                <rect class="ln" x="16" y="8" width="70" height="58" rx="1.5"/><path class="ln" d="M16 56h70M44 56v10M66 56v10"/>
                <rect class="ln soft dashed" x="24" y="16" width="54" height="32" rx="1"/>
                <path class="ln" d="M90 62l18-34 5 3-18 34-6 2z"/><path class="ln soft" d="M95 61l-4-2"/>
                <path class="dim" d="M8 8v58M5 8h6M5 66h6"/>
                <?php break; ?>
            <?php case ('chart'): ?>
                
                <path class="ln" d="M18 10v54h88"/><path class="ln soft dashed" d="M18 52h88M18 40h88M18 28h88"/>
                <rect class="ln soft dashed" x="30" y="46" width="10" height="18" rx="1"/><rect class="ln soft dashed" x="50" y="40" width="10" height="24" rx="1"/><rect class="ln soft dashed" x="70" y="50" width="10" height="14" rx="1"/>
                <path class="dim" d="M18 72h88M18 69v6M106 69v6"/>
                <?php break; ?>
            <?php default: ?>
                
                <path class="ln" d="M22 30h76v32H22z"/><path class="ln" d="M22 30l10-12h56l10 12"/><path class="ln soft dashed" d="M30 36h60v20H30z"/>
                <path class="ln" d="M52 46h16"/><circle class="ln" cx="60" cy="46" r="0.8"/>
                <path class="dim" d="M22 72h76M22 69v6M98 69v6"/>
        <?php endswitch; ?>
    </svg>
    <?php if($title): ?><div class="empty-title"><?php echo e($title); ?></div><?php endif; ?>
    <?php if(trim($slot)): ?><div class="empty-sub"><?php echo e($slot); ?></div><?php endif; ?>
</div>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/components/empty.blade.php ENDPATH**/ ?>