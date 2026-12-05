<?php use App\Support\Money; use App\Enums\OrderStage; use App\Enums\RevisionStatus; $u = auth()->user(); $next = $order->stage->next(); ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => $order->number,'crumbs' => [['Orders', route('orders.index')], $order->number]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => $order->title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->title)]); ?>
         <?php $__env->slot('below', null, []); ?> 
            <p><?php echo e($order->client->name); ?> · booked by <?php echo e($order->salesAgent->name); ?> on <?php echo e($order->created_at->format('j M Y')); ?> · due <strong class="text-body"><?php echo e($order->due_date->format('D j M')); ?></strong>
                <?php if($order->isLate()): ?><span class="text-danger"> · <?php echo e((int) $order->due_date->diffInDays(today())); ?> days late</span><?php endif; ?></p>
         <?php $__env->endSlot(); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <?php if($showFinance && $order->invoice): ?>
                <a href="<?php echo e(route('invoices.show', $order->invoice)); ?>" class="btn btn-line"><i class="fa-regular fa-file-lines me-2"></i><?php echo e($order->invoice->number); ?></a>
            <?php elseif($u->can('create', [App\Models\Invoice::class, $order])): ?>
                <button class="btn btn-line" data-bs-toggle="modal" data-bs-target="#invoiceModal"><i class="fa-regular fa-file-lines me-2"></i>Generate invoice</button>
            <?php endif; ?>
            <div class="dropdown">
                <button class="btn btn-line" data-bs-toggle="dropdown" aria-label="More actions"><i class="fa-solid fa-ellipsis"></i></button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $order)): ?><li><a class="dropdown-item" href="<?php echo e(route('orders.edit', $order)); ?>"><i class="fa-regular fa-pen-to-square me-2"></i>Edit order</a></li><?php endif; ?>
                    <li><a class="dropdown-item" href="<?php echo e(route('orders.job-sheet', $order)); ?>"><i class="fa-regular fa-file-pdf me-2"></i>Job sheet (PDF)</a></li>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('cancel', $order)): ?>
                        <li><hr class="dropdown-divider"></li>
                        <li><button class="dropdown-item text-danger" data-bs-toggle="modal" data-bs-target="#cancelModal"><i class="fa-solid fa-ban me-2"></i>Cancel order</button></li>
                    <?php endif; ?>
                </ul>
            </div>
            <?php if($next && in_array($next, $transitions, true)): ?>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#stageModal" data-stage="<?php echo e($next->value); ?>" data-label="<?php echo e($next->label()); ?>">Move to <?php echo e($next->label()); ?><i class="fa-solid fa-arrow-right ms-2"></i></button>
            <?php endif; ?>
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
    <div class="d-flex align-items-center gap-2 mb-3 mt-n3 reveal"><span class="mono text-muted"><?php echo e($order->number); ?></span><span class="text-muted">·</span><?php if (isset($component)) { $__componentOriginalffa38089de634de26ca38112e1f67dd1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalffa38089de634de26ca38112e1f67dd1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stage','data' => ['stage' => $order->stage]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stage'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['stage' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->stage)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalffa38089de634de26ca38112e1f67dd1)): ?>
<?php $attributes = $__attributesOriginalffa38089de634de26ca38112e1f67dd1; ?>
<?php unset($__attributesOriginalffa38089de634de26ca38112e1f67dd1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalffa38089de634de26ca38112e1f67dd1)): ?>
<?php $component = $__componentOriginalffa38089de634de26ca38112e1f67dd1; ?>
<?php unset($__componentOriginalffa38089de634de26ca38112e1f67dd1); ?>
<?php endif; ?>
        <?php if(count($transitions) > 1): ?>
            <div class="dropdown ms-2">
                <button class="btn btn-ghost btn-sm" data-bs-toggle="dropdown">Change stage <i class="fa-solid fa-chevron-down ms-1"></i></button>
                <ul class="dropdown-menu">
                    <?php $__currentLoopData = $transitions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><button class="dropdown-item" data-bs-toggle="modal" data-bs-target="#stageModal" data-stage="<?php echo e($t->value); ?>" data-label="<?php echo e($t->label()); ?>"><span class="status <?php echo e($t->css()); ?>"><?php echo e($t->label()); ?></span></button></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>
    </div>

    <section class="panel mb-4 reveal d1"><div class="panel-body py-4 px-4"><?php if (isset($component)) { $__componentOriginalcb6d9422bf11bb6e2fffe755e2592d2c = $component; } ?>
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
<?php endif; ?></div></section>

    <div class="row g-4">
        <div class="col-xl-8 reveal d2">
            <nav class="tabs" role="tablist">
                <a href="#t-items" class="active" data-bs-toggle="tab" role="tab">Items &amp; specification</a>
                <a href="#t-drawings" data-bs-toggle="tab" role="tab">Drawings <span class="n"><?php echo e($order->revisions->count()); ?></span></a>
                <a href="#t-materials" data-bs-toggle="tab" role="tab">Materials</a>
                <a href="#t-hours" data-bs-toggle="tab" role="tab">Bench hours <span class="n"><?php echo e(rtrim(rtrim(number_format($order->loggedHours(), 1), '0'), '.')); ?></span></a>
                <?php if($showFinance): ?><a href="#t-payments" data-bs-toggle="tab" role="tab">Payments <span class="n"><?php echo e($order->invoice?->payments->count() ?? 0); ?></span></a><?php endif; ?>
            </nav>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="t-items" role="tabpanel">
                    <section class="panel mb-4">
                        <div class="table-responsive">
                        <table class="table">
                            <thead><tr><th>Item</th><th>Product line</th><th class="t-right">Qty</th><th class="t-right">Bench h</th><?php if($showFinance): ?><th class="t-right">Unit</th><th class="t-right">Total</th><?php endif; ?></tr></thead>
                            <tbody>
                            <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr><td><div class="fw-medium"><?php echo e($item->description); ?></div><?php if($item->details): ?><div class="text-muted small-2"><?php echo e($item->details); ?></div><?php endif; ?></td>
                                    <td><?php echo e($item->product?->category?->name ?? 'Custom'); ?></td><td class="t-right num"><?php echo e($item->qty); ?></td><td class="t-right num"><?php echo e($item->bench_hours); ?></td>
                                    <?php if($showFinance): ?><td class="t-right num"><?php echo e(Money::format($item->unit_price)); ?></td><td class="t-right num"><?php echo e(Money::format($item->line_total)); ?></td><?php endif; ?></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                            <?php if($showFinance): ?>
                            <tfoot>
                                <tr><td colspan="5" class="t-right text-muted border-0 pt-3">Subtotal</td><td class="t-right num border-0 pt-3"><?php echo e(Money::format($order->subtotal)); ?></td></tr>
                                <tr><td colspan="5" class="t-right text-muted border-0 py-1">VAT <?php echo e(config('apex.vat_rate') * 100); ?>%</td><td class="t-right num border-0 py-1"><?php echo e(Money::format($order->vat_amount)); ?></td></tr>
                                <tr><td colspan="5" class="t-right fw-semibold border-0">Total, UGX</td><td class="t-right num fw-semibold border-0"><?php echo e(Money::format($order->total)); ?></td></tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                        </div>
                    </section>
                    <section class="panel">
                        <div class="panel-head"><h3>Client specification</h3><?php if($order->client_po): ?><span class="meta">PO <?php echo e($order->client_po); ?></span><?php endif; ?></div>
                        <div class="panel-body">
                            <dl class="dl">
                                <dt>Site</dt><dd><?php echo e($order->site_address ?: '—'); ?></dd>
                                <dt>Notes</dt><dd style="white-space:pre-line"><?php echo e($order->specification ?: 'No specification notes yet.'); ?></dd>
                                <dt>Deposit</dt><dd><?php echo e($order->deposit_percent); ?>% · balance <?php echo e(strtolower($order->balance_terms)); ?></dd>
                            </dl>
                        </div>
                    </section>
                </div>

                <div class="tab-pane fade" id="t-drawings" role="tabpanel">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <?php ($approved = $order->revisions->firstWhere('status', RevisionStatus::Approved) ?? $order->revisions->first()); ?>
                            <div class="drawing" style="height:280px">
                                <?php echo $__env->make('partials.plan-drawing', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                <span class="stamp"><?php echo e($approved ? $order->number.' · REV '.$approved->revision.' · '.strtoupper($approved->status->label()) : 'NO DRAWING YET'); ?></span>
                            </div>
                            <?php if($approved?->file_path): ?>
                                <a href="<?php echo e(route('revisions.download', $approved)); ?>" class="btn btn-line btn-sm mt-2"><i class="fa-solid fa-download me-1"></i>Download rev <?php echo e($approved->revision); ?></a>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <section class="panel">
                                <div class="panel-head"><h3>Revision history</h3></div>
                                <?php $__empty_1 = true; $__currentLoopData = $order->revisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <div class="d-flex gap-3 px-3 py-3 <?php echo e($loop->last ? '' : 'border-bottom'); ?>">
                                        <span class="tag <?php echo e($r->status === RevisionStatus::Approved ? 'solid' : ''); ?>"><?php echo e($r->revision); ?></span>
                                        <div class="flex-grow-1"><div class="fw-medium"><?php echo e($r->title); ?></div>
                                            <div class="text-muted small-2"><?php echo e($r->status->label()); ?> · <?php echo e($r->uploader?->name); ?> · <?php echo e($r->created_at->format('j M')); ?></div>
                                            <?php if($r->notes): ?><div class="small-2 mt-1" style="white-space:pre-line"><?php echo e($r->notes); ?></div><?php endif; ?></div>
                                        <?php if($r->file_path): ?><a href="<?php echo e(route('revisions.download', $r)); ?>" class="btn btn-ghost btn-sm" aria-label="Download revision <?php echo e($r->revision); ?>"><i class="fa-solid fa-download"></i></a><?php endif; ?>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'sheet','title' => 'No drawings yet','compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'sheet','title' => 'No drawings yet','compact' => true]); ?>The first revision will appear here once the designer uploads it. <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $attributes = $__attributesOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__attributesOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal4f22a152e0729cd34293e65bd200d933)): ?>
<?php $component = $__componentOriginal4f22a152e0729cd34293e65bd200d933; ?>
<?php unset($__componentOriginal4f22a152e0729cd34293e65bd200d933); ?>
<?php endif; ?>
                                <?php endif; ?>
                                <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('uploadDesign', $order)): ?>
                                    <div class="panel-foot"><a href="#" data-bs-toggle="modal" data-bs-target="#revisionModal"><i class="fa-solid fa-arrow-up-from-bracket me-2"></i>Upload revision <?php echo e($nextRevision); ?></a></div>
                                <?php endif; ?>
                            </section>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="t-materials" role="tabpanel">
                    <section class="panel">
                        <table class="table">
                            <thead><tr><th>Material</th><th class="t-right">Reserved</th><th class="t-right">Free stock</th><th>Status</th></tr></thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $order->reservations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr><td><?php if (isset($component)) { $__componentOriginal332ce3100d9092302ca0878dcd849433 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal332ce3100d9092302ca0878dcd849433 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.swatch','data' => ['name' => $r->material->name,'class' => 'me-2']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('swatch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($r->material->name),'class' => 'me-2']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $attributes = $__attributesOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__attributesOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $component = $__componentOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__componentOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?><?php echo e($r->material->name); ?></td><td class="t-right num"><?php echo e(rtrim(rtrim(number_format($r->qty, 2), '0'), '.')); ?> <?php echo e($r->material->unit); ?></td>
                                    <td class="t-right num"><?php echo e(rtrim(rtrim(number_format($r->material->freeQty(), 2), '0'), '.')); ?></td>
                                    <td><?php if($r->consumed_at): ?><span class="status s-delivered">Used <?php echo e($r->consumed_at->format('j M')); ?></span><?php else: ?><span class="status s-ready">Reserved</span><?php endif; ?></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="empty-cell"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'drawer','title' => 'Nothing reserved','compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'drawer','title' => 'Nothing reserved','compact' => true]); ?>Materials are reserved from stock when the order's items use standard products. <?php echo $__env->renderComponent(); ?>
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
                    </section>
                </div>

                <div class="tab-pane fade" id="t-hours" role="tabpanel">
                    <section class="panel">
                        <div class="panel-body border-bottom">
                            <div class="d-flex mb-2"><span><?php echo e(rtrim(rtrim(number_format($order->loggedHours(), 1), '0'), '.')); ?> of <?php echo e($order->bench_hours); ?> estimated hours</span><span class="ms-auto mono small"><?php echo e($order->progressPercent()); ?>%</span></div>
                            <div class="load"><div class="bar <?php echo e($order->loggedHours() > $order->bench_hours ? 'over' : ''); ?>"><span style="width:<?php echo e($order->progressPercent()); ?>%"></span></div></div>
                        </div>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('logHours', $order)): ?>
                            <form method="post" action="<?php echo e(route('orders.hours', $order)); ?>" class="panel-body border-bottom row g-2 align-items-end">
                                <?php echo csrf_field(); ?>
                                <div class="col-sm-3"><label class="form-label" for="wd">Date</label><input type="date" class="form-control" id="wd" name="work_date" value="<?php echo e(today()->toDateString()); ?>" max="<?php echo e(today()->toDateString()); ?>"></div>
                                <div class="col-sm-2"><label class="form-label" for="hh">Hours</label><input class="form-control num" id="hh" name="hours" inputmode="decimal" placeholder="6.5"></div>
                                <div class="col-sm-5"><label class="form-label" for="hn">Note</label><input class="form-control" id="hn" name="note" placeholder="Optional"></div>
                                <div class="col-sm-2"><button class="btn btn-primary w-100">Log</button></div>
                            </form>
                        <?php endif; ?>
                        <table class="table">
                            <thead><tr><th>Date</th><th>Craftsman</th><th>Note</th><th class="t-right">Hours</th></tr></thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $order->workLogs->sortByDesc('work_date')->take(30); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr><td class="num"><?php echo e($w->work_date->format('D j M')); ?></td><td><?php echo e($w->user->name); ?></td><td class="text-muted"><?php echo e($w->note); ?></td><td class="t-right num"><?php echo e($w->hours); ?></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="4" class="empty-cell"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'bench','title' => 'No bench hours yet','compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'bench','title' => 'No bench hours yet','compact' => true]); ?>Hours show up here as the craftsman logs them. <?php echo $__env->renderComponent(); ?>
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
                    </section>
                </div>

                <?php if($showFinance): ?>
                <div class="tab-pane fade" id="t-payments" role="tabpanel">
                    <section class="panel">
                        <table class="table">
                            <thead><tr><th>Receipt</th><th>Date</th><th>Method</th><th>Reference</th><th class="t-right">Amount</th></tr></thead>
                            <tbody>
                            <?php $__empty_1 = true; $__currentLoopData = $order->invoice?->payments ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <tr><td><a class="mono" href="<?php echo e(route('payments.pdf', $p)); ?>"><?php echo e($p->receipt_number); ?></a></td><td class="num"><?php echo e($p->paid_at->format('j M Y')); ?></td><td><?php echo e($p->method->label()); ?></td><td class="text-muted"><?php echo e($p->reference); ?></td><td class="t-right num"><?php echo e(Money::format($p->amount)); ?></td></tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <tr><td colspan="5" class="empty-cell"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'drawer','title' => $order->invoice ? 'No payments yet' : 'No invoice yet','compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'drawer','title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($order->invoice ? 'No payments yet' : 'No invoice yet'),'compact' => true]); ?><?php echo e($order->invoice ? 'Deposits and balance payments will be listed here.' : 'Accounts will issue the invoice for this order.'); ?> <?php echo $__env->renderComponent(); ?>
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
                    </section>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <aside class="col-xl-4 reveal d3">
            <?php if($showFinance): ?>
            <section class="panel mb-4">
                <div class="panel-head"><h3>Balance</h3><?php if($order->invoice): ?><span class="meta mono"><?php echo e($order->invoice->number); ?></span><?php endif; ?></div>
                <div class="panel-body">
                    <?php ($inv = $order->invoice); ?>
                    <div class="d-flex align-items-baseline gap-2"><span class="serif" style="font-size:2rem"><?php echo e(Money::format($inv ? $inv->balance() : $order->total)); ?></span><span class="text-muted">UGX <?php echo e($inv ? 'due' : 'not yet invoiced'); ?></span></div>
                    <div class="load my-3"><div class="bar"><span style="width:<?php echo e($order->paidPercent()); ?>%;background:var(--ok)"></span></div><span class="pct"><?php echo e($order->paidPercent()); ?>%</span></div>
                    <dl class="dl" style="grid-template-columns:1fr auto">
                        <dt>Order total</dt><dd class="num text-end"><?php echo e(Money::format($order->total)); ?></dd>
                        <dt>Paid<?php echo e($inv ? ', '.$inv->payments->count().' receipts' : ''); ?></dt><dd class="num text-end"><?php echo e(Money::format($order->amountPaid())); ?></dd>
                        <dt>Deposit <?php echo e($order->deposit_percent); ?>%</dt><dd class="num text-end"><?php echo e(Money::format(round($order->total * $order->deposit_percent / 100))); ?></dd>
                    </dl>
                </div>
            </section>
            <?php endif; ?>

            <section class="panel mb-4">
                <div class="panel-head"><h3>People</h3><?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('allocate', $order)): ?><div class="tail"><a href="#" class="small" data-bs-toggle="modal" data-bs-target="#allocateModal">Allocate</a></div><?php endif; ?></div>
                <ul class="list-unstyled m-0">
                    <li class="d-flex align-items-center gap-3 px-3 py-2 border-bottom"><span class="avatar"><?php echo e($order->client->initials()); ?></span><div><div><?php echo e($order->client->contact_name ?? $order->client->name); ?></div><div class="text-muted small-2">Client<?php echo e($order->client->contact_role ? ' · '.$order->client->contact_role : ''); ?></div></div>
                        <?php if($order->client->phone): ?><a class="ms-auto btn btn-ghost btn-sm" href="tel:<?php echo e($order->client->phone); ?>" title="<?php echo e($order->client->phone); ?>"><i class="fa-solid fa-phone"></i></a><?php endif; ?></li>
                    <li class="d-flex align-items-center gap-3 px-3 py-2 border-bottom"><span class="avatar"><?php echo e($order->salesAgent->initials()); ?></span><div><div><?php echo e($order->salesAgent->name); ?></div><div class="text-muted small-2">Sales manager</div></div></li>
                    <li class="d-flex align-items-center gap-3 px-3 py-2 border-bottom"><span class="avatar"><?php echo e($order->designer?->initials() ?? '—'); ?></span><div><div><?php echo e($order->designer?->name ?? 'No designer yet'); ?></div><div class="text-muted small-2">Designer</div></div></li>
                    <li class="d-flex align-items-center gap-3 px-3 py-2"><span class="avatar"><?php echo e($order->craftsman?->initials() ?? '—'); ?></span><div><div><?php echo e($order->craftsman?->name ?? 'Not allocated'); ?></div>
                        <div class="text-muted small-2">Craftsman<?php echo e($order->craftsman?->team ? ' · '.$order->craftsman->team : ''); ?><?php if($order->production_start): ?> · bench <?php echo e($order->production_start->format('j M')); ?>–<?php echo e(($order->production_end ?? $order->due_date)->format('j M')); ?><?php endif; ?></div></div></li>
                </ul>
            </section>

            <section class="panel">
                <div class="panel-head"><h3>Activity</h3></div>
                <div class="panel-body">
                    <ul class="timeline">
                        <?php $__currentLoopData = $order->activities->take(12); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><span class="dot <?php echo e($loop->first ? 'fill' : ''); ?>"></span><div class="t"><strong><?php echo e($a->user?->name ?? 'System'); ?></strong> <?php echo e($a->body); ?></div><div class="w"><?php echo e($a->created_at->format('d M · H:i')); ?></div></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
                <form class="panel-foot" method="post" action="<?php echo e(route('orders.notes', $order)); ?>"><?php echo csrf_field(); ?>
                    <div class="input-group"><input class="form-control" name="body" placeholder="Add a note for the team" required maxlength="255" aria-label="Note"><button class="btn btn-line">Post</button></div>
                </form>
            </section>
        </aside>
    </div>

    <?php $__env->startPush('modals'); ?>
    <div class="modal fade" id="stageModal" tabindex="-1" aria-labelledby="stageTitle">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?php echo e(route('orders.stage', $order)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('patch'); ?>
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem" id="stageTitle">Move order</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <input type="hidden" name="stage" id="stageInput">
                <p class="text-muted">The client sees the new status in their portal.</p>
                <label class="form-label" for="stageNote">Note</label>
                <textarea class="form-control" id="stageNote" name="note" rows="2" maxlength="200" placeholder="Optional"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Confirm</button></div>
        </form></div>
    </div>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('allocate', $order)): ?>
    <div class="modal fade" id="allocateModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?php echo e(route('orders.allocate', $order)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('patch'); ?>
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Allocate production</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body row g-3">
                <div class="col-6"><label class="form-label">Designer</label><select class="form-select" name="designer_id"><option value="">—</option><?php $__currentLoopData = $designers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d->id); ?>" <?php if($order->designer_id === $d->id): echo 'selected'; endif; ?>><?php echo e($d->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="col-6"><label class="form-label">Craftsman</label><select class="form-select" name="craftsman_id"><option value="">—</option><?php $__currentLoopData = $craftsmen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if($order->craftsman_id === $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?> · <?php echo e($c->team); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                <div class="col-6"><label class="form-label">Bench start</label><input type="date" class="form-control" name="production_start" value="<?php echo e($order->production_start?->toDateString()); ?>"></div>
                <div class="col-6"><label class="form-label">Bench end</label><input type="date" class="form-control" name="production_end" value="<?php echo e($order->production_end?->toDateString()); ?>"></div>
                <div class="col-12 form-text"><?php echo e($order->bench_hours); ?> bench hours estimated. Check the <a href="<?php echo e(route('schedule.index')); ?>">schedule</a> for free benches.</div>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
        </form></div>
    </div>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('uploadDesign', $order)): ?>
    <div class="modal fade" id="revisionModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?php echo e(route('revisions.store', $order)); ?>" enctype="multipart/form-data"><?php echo csrf_field(); ?>
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Upload revision <?php echo e($nextRevision); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <label class="form-label">What changed</label><input class="form-control mb-3" name="title" required maxlength="160" placeholder="e.g. Cable ports moved to centre">
                <label class="form-label">Drawing file</label><input type="file" class="form-control mb-1" name="file" required accept=".pdf,.png,.jpg,.jpeg,.dwg,.dxf,.skp">
                <div class="form-text mb-3">PDF, image, DWG, DXF or SketchUp, up to 20 MB. Stored privately.</div>
                <label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="2"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Upload</button></div>
        </form></div>
    </div>
    <?php endif; ?>
    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('cancel', $order)): ?>
    <div class="modal fade" id="cancelModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?php echo e(route('orders.cancel', $order)); ?>"><?php echo csrf_field(); ?>
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Cancel <?php echo e($order->number); ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body"><p class="text-muted">Reserved materials go back to free stock. This cannot be undone.</p>
                <label class="form-label">Reason</label><input class="form-control" name="reason" required maxlength="200"></div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Keep order</button><button class="btn btn-outline-danger">Cancel order</button></div>
        </form></div>
    </div>
    <?php endif; ?>
    <?php if($u->can('create', [App\Models\Invoice::class, $order])): ?>
    <div class="modal fade" id="invoiceModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?php echo e(route('invoices.store', $order)); ?>"><?php echo csrf_field(); ?>
            <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Generate invoice</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body">
                <p class="text-muted">Invoice for the full order value of UGX <?php echo e(Money::format($order->total)); ?> including VAT. Deposit and balance payments are recorded against it.</p>
                <label class="form-label">Balance due</label><input type="date" class="form-control mb-3" name="due_at" value="<?php echo e($order->due_date->max(today())->toDateString()); ?>" required>
                <label class="form-label">Notes on invoice</label><textarea class="form-control" name="notes" rows="2"></textarea>
            </div>
            <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Issue invoice</button></div>
        </form></div>
    </div>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/orders/show.blade.php ENDPATH**/ ?>