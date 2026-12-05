<?php use App\Support\Money; $st = request('status', 'outstanding'); $u = auth()->user(); ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Invoices','crumbs' => ['Finance', 'Invoices']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => 'Invoices & payments','lead' => 'Deposits, progress payments and balances for every order.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Invoices & payments','lead' => 'Deposits, progress payments and balances for every order.']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <?php if($u->can('reports.finance')): ?><a href="<?php echo e(route('reports.index', ['report' => 'unpaid-invoices'])); ?>" class="btn btn-line"><i class="fa-regular fa-chart-bar me-2"></i>Unpaid report</a><?php endif; ?>
            <?php if($uninvoiced->isNotEmpty()): ?><button class="btn btn-line" data-bs-toggle="modal" data-bs-target="#newInvoice"><i class="fa-regular fa-file-lines me-2"></i>Generate invoice</button><?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('payments.record')): ?><button class="btn btn-primary" data-bs-toggle="offcanvas" data-bs-target="#pay"><i class="fa-solid fa-plus me-2"></i>Record payment</button><?php endif; ?>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal00a2e3c817942d1565d2933416f28c6a)): ?>
<?php $attributes = $__attributesOriginal00a2e3c817942d1565d2933416f28c6a; ?>
<?php unset($__attributesOriginal00a2e3c817942d1565d2933416f28c6a); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal00a2e3c817942d1565d2933416f28c6a)): ?>
<?php $component = $__componentOriginal00a2e3c817942d1565d2933416f28c6a; ?>
<?php unset($__componentOriginal00a2e3c817942d1565d2933416f28c6a); ?>
<?php endif; ?>

    <section class="panel mb-4 reveal d1">
        <div class="row g-0">
            <div class="col-md-3 p-4 border-end">
                <div class="eyebrow">Outstanding</div>
                <div class="serif" style="font-size:2.25rem;line-height:1.1"><?php echo e(Money::short($outstandingTotal)); ?></div>
                <div class="text-muted small-2"><?php echo e($counts['outstanding']); ?> invoices · UGX</div>
            </div>
            <div class="col-md-9 p-4">
                <div class="d-flex mb-2"><span class="eyebrow">Ageing</span><span class="ms-auto small-2 text-muted">by days since issue</span></div>
                <?php ($colors = ['var(--heat-2)', 'var(--heat-3)', 'var(--warn)', 'var(--danger)']); ?>
                <div class="d-flex" style="height:10px;border-radius:3px;overflow:hidden;gap:2px;background:var(--surface-2)">
                    <?php $__currentLoopData = $ageing->values(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if($v > 0): ?><div style="flex:<?php echo e($v); ?>;background:<?php echo e($colors[$i]); ?>"></div><?php endif; ?> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <div class="row mt-3 small">
                    <?php $__currentLoopData = $ageing; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $v): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col"><div class="text-muted small-2 <?php echo e($loop->last && $v > 0 ? 'text-danger' : ''); ?>"><?php echo e($label); ?></div><div class="num <?php echo e($loop->last && $v > 0 ? 'text-danger' : ''); ?>"><?php echo e(Money::short($v)); ?></div></div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </section>

    <section class="panel reveal d2">
        <form class="filterbar" method="get" data-autosubmit>
            <input type="hidden" name="status" value="<?php echo e($st); ?>">
            <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="<?php echo e(request('q')); ?>" placeholder="Invoice, order or client" aria-label="Search invoices"></div>
            <?php $__currentLoopData = ['outstanding' => 'Unpaid', 'partial' => 'Part-paid', 'overdue' => 'Overdue', 'paid' => 'Paid', 'all' => 'All']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="chip <?php echo e($st === $k ? 'on' : ''); ?>" href="<?php echo e(route('invoices.index', array_merge(request()->except('page'), ['status' => $k]))); ?>"><?php echo e($label); ?> <?php if(isset($counts[$k])): ?><span class="n"><?php echo e($counts[$k]); ?></span><?php endif; ?></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <select class="form-select ms-auto" name="issued" aria-label="Issued">
                <option value="">Issued: any time</option>
                <option value="month" <?php if(request('issued') === 'month'): echo 'selected'; endif; ?>>This month</option>
                <option value="quarter" <?php if(request('issued') === 'quarter'): echo 'selected'; endif; ?>>Last 3 months</option>
            </select>
        </form>
        <?php if($invoices->isEmpty()): ?>
            <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'search','title' => 'No invoices match']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'search','title' => 'No invoices match']); ?>Try another number or client, or <a href="<?php echo e(route('invoices.index')); ?>">clear the filters</a>. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
        <?php else: ?>
        <div class="table-responsive">
            <table class="table table-hover">
                <thead><tr><th>Invoice</th><th>Client</th><th>Order</th><th>Status</th><th class="t-right">Total</th><th class="t-right">Paid</th><th class="t-right">Balance</th><th class="t-right">Due</th><th></th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><a href="<?php echo e(route('invoices.show', $inv)); ?>" class="row-link mono"><?php echo e($inv->number); ?></a></td>
                        <td><?php echo e($inv->client->name); ?></td>
                        <td><a class="mono text-muted" href="<?php echo e(route('orders.show', $inv->order)); ?>"><?php echo e($inv->order->number); ?></a></td>
                        <td><?php if($inv->isOverdue()): ?><span class="status s-overdue">Overdue <?php echo e($inv->daysOverdue()); ?>d</span><?php else: ?><span class="status <?php echo e($inv->status->css()); ?>"><?php echo e($inv->status === App\Enums\InvoiceStatus::Unpaid ? 'Deposit unpaid' : $inv->status->label()); ?></span><?php endif; ?></td>
                        <td class="t-right num"><?php echo e(Money::format($inv->total)); ?></td>
                        <td class="t-right num"><?php echo e(Money::format($inv->amount_paid)); ?></td>
                        <td class="t-right num fw-semibold <?php echo e($inv->balance() ? '' : 'text-muted fw-normal'); ?>"><?php echo e(Money::format($inv->balance())); ?></td>
                        <td class="t-right num <?php echo e($inv->isOverdue() ? 'text-danger' : ''); ?>"><?php echo e($inv->balance() ? $inv->due_at->format('d M') : '—'); ?></td>
                        <td class="t-right">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('recordPayment', $inv)): ?>
                                <button class="btn btn-line btn-sm" data-bs-toggle="offcanvas" data-bs-target="#pay" data-invoice="<?php echo e(route('payments.store', $inv)); ?>">Record</button>
                            <?php else: ?>
                                <a class="btn btn-ghost btn-sm" href="<?php echo e(route('invoices.pdf', $inv)); ?>" aria-label="Download PDF"><i class="fa-regular fa-file-pdf"></i></a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal1667981b6c071c5a4f4cc9ecb2627444 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1667981b6c071c5a4f4cc9ecb2627444 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pager','data' => ['paginator' => $invoices,'noun' => 'invoices']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pager'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($invoices),'noun' => 'invoices']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1667981b6c071c5a4f4cc9ecb2627444)): ?>
<?php $attributes = $__attributesOriginal1667981b6c071c5a4f4cc9ecb2627444; ?>
<?php unset($__attributesOriginal1667981b6c071c5a4f4cc9ecb2627444); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1667981b6c071c5a4f4cc9ecb2627444)): ?>
<?php $component = $__componentOriginal1667981b6c071c5a4f4cc9ecb2627444; ?>
<?php unset($__componentOriginal1667981b6c071c5a4f4cc9ecb2627444); ?>
<?php endif; ?>
    </section>

    <?php $__env->startPush('modals'); ?>
        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('payments.record')): ?>
            <?php echo $__env->make('invoices.partials.pay-form', ['invoices' => $payable, 'selected' => null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        <?php endif; ?>
        <?php if($uninvoiced->isNotEmpty()): ?>
        <div class="modal fade" id="newInvoice" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" id="newInvoiceForm" action="#"><?php echo csrf_field(); ?>
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Generate invoice</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <label class="form-label">Order</label>
                <select class="form-select mb-3" required onchange="this.form.action=this.value">
                    <option value="">Orders without an invoice…</option>
                    <?php $__currentLoopData = $uninvoiced; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e(route('invoices.store', $o)); ?>"><?php echo e($o->number); ?> · <?php echo e($o->client->name); ?> · UGX <?php echo e(Money::format($o->total)); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
                <label class="form-label">Balance due</label><input type="date" class="form-control mb-3" name="due_at" value="<?php echo e(today()->addDays(30)->toDateString()); ?>" required>
                <label class="form-label">Notes on invoice</label><textarea class="form-control" name="notes" rows="2"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Issue invoice</button></div>
        </form></div></div>
        <?php endif; ?>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/invoices/index.blade.php ENDPATH**/ ?>