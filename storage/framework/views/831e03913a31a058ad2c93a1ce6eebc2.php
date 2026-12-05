<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['title' => 'Client portal']));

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

foreach (array_filter((['title' => 'Client portal']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>
<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title); ?> · <?php echo e(config('apex.company.short')); ?></title>
    <?php echo $__env->make('partials.theme-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body>
<?php ($me = auth()->user()); ?>
<nav class="pnav">
    <div class="inner">
        <a class="brand p-0" href="<?php echo e(route('portal.home')); ?>"><span class="brand-mark">A</span><span class="brand-name">Apex<small>Client portal</small></span></a>
        <a href="<?php echo e(route('portal.home')); ?>" class="l <?php echo e(request()->routeIs('portal.home') ? 'on' : ''); ?>">Overview</a>
        <a href="<?php echo e(route('portal.home')); ?>#orders" class="l">Orders</a>
        <a href="<?php echo e(route('portal.home')); ?>#billing" class="l d-none d-sm-inline">Invoices &amp; receipts</a>
        <a href="<?php echo e(route('portal.home')); ?>#docs" class="l d-none d-md-inline">Drawings</a>
        <div class="ms-auto d-flex align-items-center gap-2">
            <?php echo $__env->make('partials.accent-picker', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="button" class="icon-btn theme-toggle" data-theme-toggle aria-label="Switch theme"><i class="fa-solid fa-sun"></i><i class="fa-solid fa-moon"></i></button>
            <span class="text-muted small d-none d-md-inline"><?php echo e($me->client?->name); ?></span>
            <div class="dropdown"><button class="btn btn-ghost p-0" data-bs-toggle="dropdown" aria-label="Account"><span class="avatar"><?php echo e($me->initials()); ?></span></button>
                <ul class="dropdown-menu dropdown-menu-end"><li><span class="dropdown-item-text small text-muted"><?php echo e($me->name); ?></span></li>
                    <li><a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>">Account &amp; password</a></li>
                    <li><form method="post" action="<?php echo e(route('logout')); ?>"><?php echo csrf_field(); ?><button class="dropdown-item">Sign out</button></form></li></ul></div>
        </div>
    </div>
</nav>
<main class="wrap">
    <?php if(session('status')): ?><div class="callout ok mt-4" role="status"><?php echo e(session('status')); ?></div><?php endif; ?>
    <?php if($errors->any()): ?><div class="callout danger mt-4" role="alert"><?php echo e($errors->first()); ?></div><?php endif; ?>
    <?php echo e($slot); ?>

</main>
</body>
</html>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/components/portal-layout.blade.php ENDPATH**/ ?>