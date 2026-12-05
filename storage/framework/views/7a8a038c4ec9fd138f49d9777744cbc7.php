<?php use App\Support\Money; use App\Enums\RevisionStatus; ?>
<?php if (isset($component)) { $__componentOriginalb3b4e25e31274b83c23af9eed7c9e4b9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb3b4e25e31274b83c23af9eed7c9e4b9 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.portal-layout','data' => ['title' => $order->number]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('portal-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->number)]); ?>
    <header class="hero pb-4">
        <a href="<?php echo e(route('portal.home')); ?>" class="small"><i class="fa-solid fa-arrow-left me-1"></i>All orders</a>
        <div class="eyebrow mt-4 mb-3"><?php echo e($order->number); ?><?php if($order->client_po): ?> · PO <?php echo e($order->client_po); ?><?php endif; ?></div>
        <h1><?php echo e($order->title); ?></h1>
        <p class="text-muted mt-3 mb-5"><?php echo e($order->stage->isOpen() ? 'Planned delivery '.$order->due_date->format('l j F Y') : $order->stage->label()); ?> · <?php echo e($order->site_address); ?></p>
        <?php if (isset($component)) { $__componentOriginalcb6d9422bf11bb6e2fffe755e2592d2c = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalcb6d9422bf11bb6e2fffe755e2592d2c = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.rail','data' => ['order' => $order]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('rail'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['order' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order)]); ?>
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
    </header>

    <?php ($pending = $order->revisions->firstWhere('status', RevisionStatus::Pending)); ?>
    <?php if($pending): ?>
    <section class="blk" id="review">
        <h2 class="mb-3">Review drawing revision <?php echo e($pending->revision); ?></h2>
        <div class="row g-4">
            <div class="col-md-5"><div class="drawing" style="height:220px"><?php echo $__env->make('partials.plan-drawing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><span class="stamp"><?php echo e($order->number); ?> · REV <?php echo e($pending->revision); ?></span></div>
                <a href="<?php echo e(route('revisions.download', $pending)); ?>" class="btn btn-line btn-sm mt-2"><i class="fa-solid fa-download me-1"></i>Open full drawing</a></div>
            <div class="col-md-7">
                <p class="fw-medium mb-1"><?php echo e($pending->title); ?></p>
                <?php if($pending->notes): ?><p class="text-muted small" style="white-space:pre-line"><?php echo e($pending->notes); ?></p><?php endif; ?>
                <form method="post" action="<?php echo e(route('portal.revisions.review', $pending)); ?>" class="mt-3"><?php echo csrf_field(); ?>
                    <label class="form-label" for="comment">Comments for the designer</label>
                    <textarea class="form-control mb-3" id="comment" name="comment" rows="3" placeholder="Required if you ask for changes"></textarea>
                    <div class="d-flex gap-2">
                        <button class="btn btn-primary" name="decision" value="approve"><i class="fa-solid fa-check me-2"></i>Approve for production</button>
                        <button class="btn btn-line" name="decision" value="changes">Ask for changes</button>
                    </div>
                    <div class="form-text mt-2">Approving sends the order to the workshop. Your name and the time are recorded.</div>
                </form>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <section class="blk">
        <div class="row g-5">
            <div class="col-lg-7">
                <h2 class="mb-3">Items</h2>
                <table class="table">
                    <thead><tr><th>Item</th><th class="t-right">Qty</th><th class="t-right">Amount, UGX</th></tr></thead>
                    <tbody><?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($i->description); ?><div class="small-2 text-muted"><?php echo e($i->details); ?></div></td><td class="t-right num"><?php echo e($i->qty); ?></td><td class="t-right num"><?php echo e(Money::format($i->line_total)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody>
                    <tfoot><tr><td colspan="2" class="t-right text-muted border-0">Total incl. VAT</td><td class="t-right num fw-semibold border-0"><?php echo e(Money::format($order->total)); ?></td></tr></tfoot>
                </table>
                <h2 class="mb-3 mt-5">Drawings</h2>
                <?php $__empty_1 = true; $__currentLoopData = $order->revisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex gap-3 py-2 border-bottom align-items-center"><span class="tag <?php echo e($r->status === RevisionStatus::Approved ? 'solid' : ''); ?>"><?php echo e($r->revision); ?></span>
                        <div class="flex-grow-1"><div><?php echo e($r->title); ?></div><div class="small-2 text-muted"><?php echo e($r->status->label()); ?> · <?php echo e($r->created_at->format('j M Y')); ?></div></div>
                        <?php if($r->file_path): ?><a href="<?php echo e(route('revisions.download', $r)); ?>" class="btn btn-ghost btn-sm" aria-label="Download revision <?php echo e($r->revision); ?>"><i class="fa-solid fa-download"></i></a><?php endif; ?></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <p class="text-muted">No drawings yet.</p> <?php endif; ?>
            </div>
            <div class="col-lg-5">
                <?php if($order->invoice): ?>
                <h2 class="mb-3">Payments</h2>
                <div class="serif" style="font-size:2rem"><?php echo e(Money::format($order->invoice->balance())); ?> <span class="text-muted" style="font-family:var(--font-sans);font-size:.875rem">UGX due</span></div>
                <div class="load my-3"><div class="bar"><span style="width:<?php echo e($order->invoice->paidPercent()); ?>%;background:var(--ok)"></span></div><span class="pct"><?php echo e($order->invoice->paidPercent()); ?>%</span></div>
                <a href="<?php echo e(route('invoices.pdf', $order->invoice)); ?>" class="d-block small mb-2"><i class="fa-regular fa-file-pdf me-1"></i>Invoice <?php echo e($order->invoice->number); ?></a>
                <?php $__currentLoopData = $order->invoice->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a href="<?php echo e(route('payments.pdf', $p)); ?>" class="d-block small mb-2"><i class="fa-regular fa-file-pdf me-1"></i>Receipt <?php echo e($p->receipt_number); ?> · <?php echo e(Money::format($p->amount)); ?></a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
                <h2 class="mb-3 mt-5">Updates</h2>
                <ul class="timeline">
                    <?php $__empty_1 = true; $__currentLoopData = $order->activities->take(10); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <li><span class="dot <?php echo e($loop->first ? 'fill' : ''); ?>"></span><div class="t"><?php echo e($a->user?->isClient() ? 'You' : 'Apex'); ?> <?php echo e($a->body); ?></div><div class="w"><?php echo e($a->created_at->format('d M · H:i')); ?></div></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?> <li class="text-muted">No updates yet.</li> <?php endif; ?>
                </ul>
            </div>
        </div>
    </section>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/portal/order.blade.php ENDPATH**/ ?>