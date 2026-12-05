<?php use App\Support\Money; use App\Enums\OrderStage; use App\Enums\RevisionStatus; ?>
<?php if (isset($component)) { $__componentOriginalb3b4e25e31274b83c23af9eed7c9e4b9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb3b4e25e31274b83c23af9eed7c9e4b9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal-layout','data' => ['title' => 'Overview']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Overview']); ?>
    <?php if($focus): ?>
    <header class="hero reveal">
        <div class="eyebrow mb-3"><?php echo e($focus->number); ?> · <?php echo e($focus->title); ?></div>
        <?php ($pending = $focus->revisions->firstWhere('status', RevisionStatus::Pending)); ?>
        <h1>
            <?php if($pending): ?> A new drawing is <em>ready for your review</em>.
            <?php elseif($focus->stage === OrderStage::Delivered): ?> Your <?php echo e(\Illuminate\Support\Str::lower($focus->title)); ?> was <em>delivered</em>.
            <?php else: ?> Your <?php echo e(\Illuminate\Support\Str::lower($focus->title)); ?> is <em><?php echo e(match ($focus->stage) { OrderStage::Design => 'being designed', OrderStage::DesignApproved => 'approved for the workshop', OrderStage::InProduction => 'in production', OrderStage::QualityCheck => 'in quality check', OrderStage::Ready => 'ready for delivery', default => \Illuminate\Support\Str::lower($focus->stage->label()) }); ?></em>.
            <?php endif; ?>
        </h1>
        <p class="text-muted mt-3 mb-5" style="font-size:1rem;max-width:56ch">
            <?php if($pending): ?> Revision <?php echo e($pending->revision); ?>: <?php echo e($pending->title); ?>. Approve it or ask for changes below.
            <?php elseif($focus->stage->isOpen()): ?> Planned delivery <strong class="text-body"><?php echo e($focus->due_date->format('l j F')); ?></strong>. <?php echo e($focus->salesAgent->firstName()); ?> will confirm the delivery slot with you.
            <?php else: ?> Delivered <?php echo e($focus->delivered_at?->format('j F Y')); ?>. Thank you for working with us.
            <?php endif; ?>
        </p>
        <?php if (isset($component)) { $__componentOriginalcb6d9422bf11bb6e2fffe755e2592d2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcb6d9422bf11bb6e2fffe755e2592d2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.rail','data' => ['order' => $focus]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('rail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['order' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($focus)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalcb6d9422bf11bb6e2fffe755e2592d2c)): ?>
<?php $attributes = $__attributesOriginalcb6d9422bf11bb6e2fffe755e2592d2c; ?>
<?php unset($__attributesOriginalcb6d9422bf11bb6e2fffe755e2592d2c); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalcb6d9422bf11bb6e2fffe755e2592d2c)): ?>
<?php $component = $__componentOriginalcb6d9422bf11bb6e2fffe755e2592d2c; ?>
<?php unset($__componentOriginalcb6d9422bf11bb6e2fffe755e2592d2c); ?>
<?php endif; ?>
        <div class="mt-4 d-flex gap-2 flex-wrap">
            <a href="<?php echo e(route('portal.orders.show', $focus)); ?>" class="btn btn-ink">Order details</a>
            <?php if($pending): ?><a href="<?php echo e(route('portal.orders.show', $focus)); ?>#review" class="btn btn-primary">Review revision <?php echo e($pending->revision); ?></a><?php endif; ?>
        </div>
    </header>
    <?php else: ?>
    <header class="hero"><h1>Welcome, <?php echo e(auth()->user()->firstName()); ?>.</h1><p class="text-muted mt-3">You have no orders with us yet.</p></header>
    <?php endif; ?>

    <section class="blk reveal d1" id="orders">
        <div class="d-flex align-items-baseline mb-3"><h2>Orders</h2><span class="text-muted ms-3 small"><?php echo e($orders->count()); ?> in total</span></div>
        <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <a class="orderrow" href="<?php echo e(route('portal.orders.show', $o)); ?>"><div><div class="fw-medium"><?php echo e($o->title); ?></div><div class="mono small-2 text-muted"><?php echo e($o->number); ?></div></div>
                <?php if (isset($component)) { $__componentOriginalffa38089de634de26ca38112e1f67dd1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalffa38089de634de26ca38112e1f67dd1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stage','data' => ['stage' => $o->stage]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stage'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['stage' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($o->stage)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalffa38089de634de26ca38112e1f67dd1)): ?>
<?php $attributes = $__attributesOriginalffa38089de634de26ca38112e1f67dd1; ?>
<?php unset($__attributesOriginalffa38089de634de26ca38112e1f67dd1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalffa38089de634de26ca38112e1f67dd1)): ?>
<?php $component = $__componentOriginalffa38089de634de26ca38112e1f67dd1; ?>
<?php unset($__componentOriginalffa38089de634de26ca38112e1f67dd1); ?>
<?php endif; ?><span class="num text-muted hide-sm"><?php echo e($o->stage->isOpen() ? 'Due '.$o->due_date->format('j M') : $o->due_date->format('j M Y')); ?></span><i class="fa-solid fa-chevron-right text-muted small hide-sm"></i></a>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </section>

    <section class="blk reveal d2" id="billing">
        <div class="row g-5">
            <div class="col-lg-4">
                <h2 class="mb-2">Invoices &amp; receipts</h2>
                <p class="text-muted small">Pay by bank transfer or mobile money using the invoice number as reference.<br><?php echo e(config('apex.company.bank')); ?><br><?php echo e(config('apex.company.mobile_money')); ?></p>
                <?php if($openInvoice): ?>
                    <div class="serif mt-4" style="font-size:2.5rem;line-height:1"><?php echo e(Money::format($openInvoice->balance())); ?></div>
                    <div class="text-muted small mb-3">UGX due <?php echo e($openInvoice->due_at->format('j M')); ?> · <?php echo e($openInvoice->number); ?></div>
                    <div class="load"><div class="bar"><span style="width:<?php echo e($openInvoice->paidPercent()); ?>%;background:var(--ok)"></span></div><span class="pct"><?php echo e($openInvoice->paidPercent()); ?>%</span></div>
                <?php else: ?>
                    <div class="callout ok mt-4 small">You have no outstanding balance.</div>
                <?php endif; ?>
            </div>
            <div class="col-lg-8">
                <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Document</th><th>Date</th><th class="t-right">Amount, UGX</th><th></th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $documents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td><span class="mono"><?php echo e($d['number']); ?></span><div class="small-2 text-muted"><?php echo e($d['label']); ?></div></td><td class="num"><?php echo e($d['date']->format('j M Y')); ?></td><td class="t-right num"><?php echo e(Money::format($d['amount'])); ?></td>
                            <td class="t-right"><a href="<?php echo e($d['url']); ?>" class="btn btn-ghost btn-sm"><i class="fa-solid fa-download me-1"></i>PDF</a></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="empty-cell"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'drawer','title' => 'No invoices yet','compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'drawer','title' => 'No invoices yet','compact' => true]); ?>Invoices appear here as soon as we issue them. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?></td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>
        </div>
    </section>

    <section class="blk reveal d3" id="docs">
        <div class="d-flex align-items-baseline mb-3"><h2>Drawings</h2><span class="text-muted ms-3 small">Design specifications for your orders</span></div>
        <div class="row g-3">
            <?php $__empty_1 = true; $__currentLoopData = $drawings->take(9); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <div class="col-md-4"><a class="doccard" href="<?php echo e(route('revisions.download', $r)); ?>"><div class="drawing thumb"></div>
                    <div class="text-truncate"><div class="fw-medium text-truncate"><?php echo e($r->order->title); ?> · rev <?php echo e($r->revision); ?></div><div class="small-2 text-muted"><?php echo e($r->status->label()); ?> · <?php echo e($r->created_at->format('j M Y')); ?></div></div>
                    <i class="fa-solid fa-download ms-auto text-muted"></i></a></div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="col-12 text-muted">No drawings yet.</div>
            <?php endif; ?>
        </div>
    </section>

    <?php if($manager): ?>
    <section class="blk d-flex align-items-center gap-3 mb-5 flex-wrap">
        <span class="avatar lg"><?php echo e($manager->initials()); ?></span>
        <div><div class="fw-medium"><?php echo e($manager->name); ?>, your account manager</div><div class="text-muted small"><?php echo e($manager->phone); ?> · <?php echo e($manager->email); ?></div></div>
    </section>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb3b4e25e31274b83c23af9eed7c9e4b9)): ?>
<?php $attributes = $__attributesOriginalb3b4e25e31274b83c23af9eed7c9e4b9; ?>
<?php unset($__attributesOriginalb3b4e25e31274b83c23af9eed7c9e4b9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb3b4e25e31274b83c23af9eed7c9e4b9)): ?>
<?php $component = $__componentOriginalb3b4e25e31274b83c23af9eed7c9e4b9; ?>
<?php unset($__componentOriginalb3b4e25e31274b83c23af9eed7c9e4b9); ?>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/portal/home.blade.php ENDPATH**/ ?>