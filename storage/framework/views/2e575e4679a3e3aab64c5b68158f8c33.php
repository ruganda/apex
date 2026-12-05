<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Sign in · <?php echo e(config('apex.company.short')); ?></title>
    <?php echo $__env->make('partials.theme-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
<button type="button" class="icon-btn theme-toggle theme-float" data-theme-toggle aria-label="Switch theme"><i class="fa-solid fa-sun"></i><i class="fa-solid fa-moon"></i></button>
<div class="login">
    <section class="login-art">
        <div class="d-flex align-items-center gap-2 mb-5">
            <span class="brand-mark">A</span>
            <span class="brand-name">Apex<small>Custom Furniture &amp; Commercial Interiors</small></span>
        </div>
        <h1 class="reveal">Every order, from <em>drawing</em> to delivery.</h1>
        <p class="text-muted mt-3 reveal d1" style="max-width:42ch;font-size:.9375rem">Orders, drawings, bench schedules and payments, kept in one place for the sales floor, the workshop and accounts.</p>
        <div class="sheet reveal d2">
            <?php echo $__env->make('partials.chair-drawing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <div class="titleblock">
                <div><b>Drawing</b>APX-CH-014</div><div><b>Item</b>Boardroom chair</div><div><b>Rev</b>C · approved</div><div><b>Scale</b>1:10</div>
            </div>
        </div>
    </section>
    <section class="login-form">
        <div class="reveal d1 w-100" style="max-width:360px;margin:0 auto">
            <?php echo e($slot); ?>

        </div>
    </section>
</div>
</body>
</html>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/layouts/guest.blade.php ENDPATH**/ ?>