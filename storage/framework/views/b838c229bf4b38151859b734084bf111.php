
<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['kind' => 'crate']));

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

foreach (array_filter((['kind' => 'crate']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<span <?php echo e($attributes->merge(['class' => 'glyph'])); ?> aria-hidden="true">
<svg viewBox="0 0 64 48">
    <?php switch($kind):
        case ('chair'): ?>
            <rect class="ln" x="22" y="6" width="20" height="18" rx="3"/><rect class="ln" x="19" y="25" width="26" height="5" rx="1.5"/>
            <path class="ln" d="M32 30v8M24 42l8-4 8 4"/><circle class="ln" cx="24" cy="43" r="1.4"/><circle class="ln" cx="40" cy="43" r="1.4"/>
            <path class="dim" d="M50 6v24M48 6h4M48 30h4"/>
            <?php break; ?>
        <?php case ('desk'): ?>
            <rect class="ln" x="8" y="16" width="48" height="4" rx="1"/><path class="ln" d="M12 20v22M52 20v22M40 20v10h12"/>
            <path class="dim" d="M8 10h48M8 8v4M56 8v4"/>
            <?php break; ?>
        <?php case ('table'): ?>
            <ellipse class="ln" cx="32" cy="18" rx="26" ry="7"/><path class="ln" d="M22 24l-3 18M42 24l3 18M26 25v12M38 25v12"/>
            <path class="dim" d="M6 6h52M6 4v4M58 4v4"/>
            <?php break; ?>
        <?php case ('stool'): ?>
            <ellipse class="ln" cx="32" cy="10" rx="11" ry="3.5"/><path class="ln" d="M24 12l-5 30M40 12l5 30M23 30h18"/>
            <path class="dim" d="M54 8v34M52 8h4M52 42h4"/>
            <?php break; ?>
        <?php case ('shelf'): ?>
            <rect class="ln" x="16" y="4" width="32" height="40" rx="1"/><path class="ln" d="M16 14h32M16 24h32M16 34h32"/>
            <path class="ln" d="M20 8v5M23 9v4M27 7v6M34 18v5M37 18v5M21 28h7v5h-7z"/>
            <path class="dim" d="M10 4v40M8 4h4M8 44h4"/>
            <?php break; ?>
        <?php default: ?>
            <path class="ln" d="M12 16l20-8 20 8v20l-20 8-20-8z"/><path class="ln" d="M12 16l20 8 20-8M32 24v20"/>
            <path class="dim" d="M56 16v20M54 16h4M54 36h4"/>
    <?php endswitch; ?>
</svg>
</span>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/components/glyph.blade.php ENDPATH**/ ?>