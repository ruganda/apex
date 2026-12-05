<?php use App\Support\Money; $c = config('apex.company'); ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => $invoice->number,'crumbs' => [['Invoices', route('invoices.index')], $invoice->number]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <div class="d-flex flex-wrap align-items-center gap-2 mb-4 reveal" style="max-width:820px;margin:0 auto">
        <?php if($invoice->isOverdue()): ?><span class="status s-overdue">Overdue <?php echo e($invoice->daysOverdue()); ?> days · balance <?php echo e(Money::format($invoice->balance())); ?></span>
        <?php else: ?><span class="status <?php echo e($invoice->status->css()); ?>"><?php echo e($invoice->status->label()); ?><?php if($invoice->balance()): ?> · balance <?php echo e(Money::format($invoice->balance())); ?><?php endif; ?></span><?php endif; ?>
        <div class="ms-auto d-flex gap-2">
            <a class="btn btn-line" href="<?php echo e(route('invoices.pdf', $invoice)); ?>"><i class="fa-regular fa-file-pdf me-2"></i>PDF</a>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('void', $invoice)): ?>
                <form method="post" action="<?php echo e(route('invoices.void', $invoice)); ?>" onsubmit="return confirm('Void <?php echo e($invoice->number); ?>?')"><?php echo csrf_field(); ?><button class="btn btn-line">Void</button></form>
            <?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('recordPayment', $invoice)): ?><button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#pay">Record payment</button><?php endif; ?>
        </div>
    </div>

    <article class="doc reveal d1">
        <div class="d-flex align-items-start flex-wrap gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 mb-4"><span class="brand-mark">A</span><span class="brand-name">Apex Custom Furniture<small>&amp; Commercial Interiors Ltd</small></span></div>
                <h2>Invoice</h2>
                <div class="mono text-muted mt-2"><?php echo e($invoice->number); ?></div>
            </div>
            <div class="ms-auto text-end small text-ink-2" style="line-height:1.7"><?php echo implode('<br>', array_map('e', $c['address'])); ?><br>TIN <?php echo e($c['tin']); ?><br><?php echo e($c['email']); ?></div>
        </div>
        <div class="rule2"></div>
        <div class="row py-4 small">
            <div class="col-sm-5"><div class="eyebrow mb-1">Billed to</div><strong><?php echo e($invoice->client->name); ?></strong><br>
                <?php if($invoice->client->contact_name): ?>Attn. <?php echo e($invoice->client->contact_name); ?><br><?php endif; ?> <?php echo e($invoice->client->address); ?><?php if($invoice->client->tin): ?><br>TIN <?php echo e($invoice->client->tin); ?><?php endif; ?></div>
            <div class="col-sm-7">
                <dl class="dl" style="grid-template-columns:1fr auto">
                    <dt>Order</dt><dd class="mono text-end"><a href="<?php echo e(route('orders.show', $invoice->order)); ?>"><?php echo e($invoice->order->number); ?></a></dd>
                    <?php if($invoice->order->client_po): ?><dt>Client PO</dt><dd class="mono text-end"><?php echo e($invoice->order->client_po); ?></dd><?php endif; ?>
                    <dt>Issued</dt><dd class="num text-end"><?php echo e($invoice->issued_at->format('j F Y')); ?></dd>
                    <dt>Balance due</dt><dd class="num text-end"><?php echo e($invoice->order->balance_terms); ?> · <?php echo e($invoice->due_at->format('j M Y')); ?></dd>
                </dl>
            </div>
        </div>
        <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Description</th><th class="t-right">Qty</th><th class="t-right">Unit, UGX</th><th class="t-right">Amount, UGX</th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $invoice->order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td><?php echo e($item->description); ?><?php if($item->details): ?><div class="text-muted small-2"><?php echo e($item->details); ?></div><?php endif; ?></td><td class="t-right num"><?php echo e($item->qty); ?></td><td class="t-right num"><?php echo e(Money::format($item->unit_price)); ?></td><td class="t-right num"><?php echo e(Money::format($item->line_total)); ?></td></tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        </div>
        <div class="row mt-3">
            <div class="col-sm-6 small text-muted"><div class="eyebrow mb-1">Payment</div><?php echo e($c['bank']); ?><br><?php echo e($c['mobile_money']); ?><br>Quote the invoice number as reference.
                <?php if($invoice->notes): ?><div class="mt-3 text-body"><?php echo e($invoice->notes); ?></div><?php endif; ?></div>
            <div class="col-sm-6 small">
                <div class="total-line"><span class="text-muted">Subtotal</span><span class="num"><?php echo e(Money::format($invoice->subtotal)); ?></span></div>
                <div class="total-line"><span class="text-muted">VAT <?php echo e(config('apex.vat_rate') * 100); ?>%</span><span class="num"><?php echo e(Money::format($invoice->vat_amount)); ?></span></div>
                <div class="total-line"><span>Total</span><span class="num"><?php echo e(Money::format($invoice->total)); ?></span></div>
                <?php $__currentLoopData = $invoice->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="total-line text-muted"><span>Paid · <a href="<?php echo e(route('payments.pdf', $p)); ?>" class="text-muted"><?php echo e($p->receipt_number); ?></a>, <?php echo e($p->paid_at->format('j M')); ?></span><span class="num">−<?php echo e(Money::format($p->amount)); ?></span></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <div class="total-line grand"><span>Balance due, UGX</span><span class="num"><?php echo e(Money::format($invoice->balance())); ?></span></div>
            </div>
        </div>
    </article>

    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('recordPayment', $invoice)): ?>
        <?php $__env->startPush('modals'); ?><?php echo $__env->make('invoices.partials.pay-form', ['invoices' => collect([$invoice]), 'selected' => $invoice], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php $__env->stopPush(); ?>
    <?php endif; ?>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $attributes = $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54)): ?>
<?php $component = $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54; ?>
<?php unset($__componentOriginal9ac128a9029c0e4701924bd2d73d7f54); ?>
<?php endif; ?>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/invoices/show.blade.php ENDPATH**/ ?>