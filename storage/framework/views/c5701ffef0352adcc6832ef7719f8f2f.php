<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo e($title ? $title.' · ' : ''); ?><?php echo e(config('apex.company.short')); ?></title>
    <?php echo $__env->make('partials.theme-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php echo $__env->yieldPushContent('head'); ?>
</head>
<body>
<?php ($me = auth()->user()); ?>
<div class="app">
    <aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
        <a class="brand" href="<?php echo e(route('home')); ?>">
            <span class="brand-mark">A</span>
            <span class="brand-name">Apex<small>Furniture &amp; Interiors</small></span>
        </a>
        <?php $__currentLoopData = $nav; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $links): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="nav-group">
                <span class="eyebrow"><?php echo e($group); ?></span>
                <?php $__currentLoopData = $links; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $l): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a class="side-link <?php echo e($l['active'] ? 'active' : ''); ?>" href="<?php echo e($l['url']); ?>" <?php if($l['active']): ?> aria-current="page" <?php endif; ?>>
                        <i class="<?php echo e($l['icon']); ?>"></i><?php echo e($l['label']); ?>

                        <?php if($l['count']): ?> <span class="count"><?php echo e($l['count']); ?></span> <?php endif; ?>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <div class="side-foot">
            <div class="dropup">
                <a class="side-link" href="#" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="avatar sm"><?php echo e($me->initials()); ?></span>
                    <span class="lh-sm text-truncate"><span class="d-block text-truncate"><?php echo e($me->name); ?></span><span class="small-2 text-muted"><?php echo e($me->role()?->label()); ?><?php echo e($me->team ? ' · '.$me->team : ''); ?></span></span>
                    <i class="fa-solid fa-ellipsis ms-auto"></i>
                </a>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="<?php echo e(route('profile.edit')); ?>"><i class="fa-regular fa-user me-2"></i>Profile &amp; password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" id="logoutForm"><?php echo csrf_field(); ?>
                            <button class="dropdown-item"><i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Sign out</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <button class="icon-btn d-lg-none" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Open menu"><i class="fa-solid fa-bars"></i></button>
            <nav class="crumbs" aria-label="Breadcrumb">
                <?php $__currentLoopData = $crumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php ([$label, $url] = is_array($c) ? $c : [$c, null]); ?>
                    <?php if($loop->last): ?>
                        <span class="here"><?php echo e($label); ?></span>
                    <?php else: ?>
                        <?php if($url): ?><a href="<?php echo e($url); ?>"><?php echo e($label); ?></a><?php else: ?><span><?php echo e($label); ?></span><?php endif; ?><span class="sep">/</span>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
            <div class="search-cmd" data-search-url="<?php echo e(route('ajax.search')); ?>">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input id="globalSearch" class="form-control" placeholder="Search clients, orders, invoices" autocomplete="off" aria-label="Search">
                <button type="button" class="kbd-btn" data-palette-open aria-label="Open command palette (Ctrl or Cmd + K)"><kbd class="mod-key">⌘K</kbd></button>
                <div class="suggest" id="globalSuggest" role="listbox"></div>
            </div>
            <?php echo $__env->make('partials.accent-picker', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="button" class="icon-btn theme-toggle" data-theme-toggle aria-label="Switch theme"><i class="fa-solid fa-sun"></i><i class="fa-solid fa-moon"></i></button>
        </header>

        <main class="page">
            <?php if(session('status')): ?>
                <div class="callout ok mb-4 d-flex align-items-center" role="status"><i class="fa-solid fa-check me-2"></i><?php echo e(session('status')); ?>

                    <button type="button" class="btn-close ms-auto small" onclick="this.parentElement.remove()" aria-label="Dismiss"></button></div>
            <?php endif; ?>
            <?php if($errors->any() && ! ($hideErrorSummary ?? false)): ?>
                <div class="callout danger mb-4" role="alert">
                    <strong>Please check the form.</strong>
                    <ul class="mb-0 mt-1 ps-3"><?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($e); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></ul>
                </div>
            <?php endif; ?>
            <?php echo e($slot); ?>

        </main>
    </div>
</div>
<div class="palette" id="palette" role="dialog" aria-modal="true" aria-label="Command palette" hidden>
    <div class="palette-scrim" data-palette-close></div>
    <div class="palette-box">
        <div class="palette-input"><i class="fa-solid fa-magnifying-glass"></i>
            <input id="paletteInput" placeholder="Type a command, or search clients, orders, invoices…" autocomplete="off" spellcheck="false" role="combobox" aria-expanded="true" aria-controls="paletteList">
            <kbd>esc</kbd></div>
        <div class="palette-list" id="paletteList" role="listbox" data-search-url="<?php echo e(route('ajax.search')); ?>"></div>
        <div class="palette-foot"><span><kbd>↑</kbd><kbd>↓</kbd> move</span><span><kbd>↵</kbd> open</span><span class="ms-auto"><kbd class="mod-key">⌘K</kbd> toggle</span></div>
    </div>
</div>
<script type="application/json" id="paletteCommands"><?php echo json_encode($commands, 15, 512) ?></script>
<?php echo $__env->yieldPushContent('modals'); ?>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/layouts/app.blade.php ENDPATH**/ ?>