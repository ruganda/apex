<?php use App\Enums\OrderStage; use App\Support\Money; $f = request()->only(['q', 'stage', 'agent', 'due', 'category']); ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Orders','crumbs' => ['Operations', 'Orders']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => 'Orders','lead' => $total.' orders you can see. Filters stay in the address bar, so a filtered view can be shared.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Orders','lead' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($total.' orders you can see. Filters stay in the address bar, so a filtered view can be shared.')]); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('orders.export', request()->query())); ?>" class="btn btn-line"><i class="fa-solid fa-file-csv me-2"></i>Export view</a>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('create', App\Models\Order::class)): ?>
                <a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>New order</a>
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

    <section class="panel reveal d1">
        <form class="filterbar" method="get" data-autosubmit>
            <?php if(request('stage')): ?><input type="hidden" name="stage" value="<?php echo e(request('stage')); ?>"><?php endif; ?>
            <div class="search">
                <i class="fa-solid fa-magnifying-glass"></i>
                <input class="form-control" name="q" value="<?php echo e(request('q')); ?>" placeholder="Order number, client or item" aria-label="Search orders">
            </div>
            <?php if($agents->count() > 1 && auth()->user()->can('orders.view-all')): ?>
                <select class="form-select" name="agent" aria-label="Sales agent">
                    <option value="">All sales agents</option>
                    <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a->id); ?>" <?php if(request('agent') == $a->id): echo 'selected'; endif; ?>><?php echo e($a->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            <?php endif; ?>
            <select class="form-select" name="due" aria-label="Due date">
                <option value="">Any due date</option>
                <option value="week" <?php if(request('due') === 'week'): echo 'selected'; endif; ?>>Due this week</option>
                <option value="overdue" <?php if(request('due') === 'overdue'): echo 'selected'; endif; ?>>Overdue</option>
                <option value="month" <?php if(request('due') === 'month'): echo 'selected'; endif; ?>>Next 30 days</option>
            </select>
            <select class="form-select" name="category" aria-label="Product line">
                <option value="">All product lines</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if(request('category') == $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <?php if(array_filter($f)): ?><a href="<?php echo e(route('orders.index')); ?>" class="btn btn-ghost btn-sm ms-auto"><i class="fa-solid fa-rotate-left me-1"></i>Reset</a><?php endif; ?>
        </form>
        <div class="filterbar" style="gap:6px">
            <a class="chip <?php echo e(! request('stage') ? 'on' : ''); ?>" href="<?php echo e(route('orders.index', array_merge($f, ['stage' => null]))); ?>">All <span class="n"><?php echo e($total); ?></span></a>
            <?php $__currentLoopData = array_merge(OrderStage::pipeline(), [OrderStage::Cancelled]); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if(($counts[$s->value] ?? 0) > 0 || $s->isOpen()): ?>
                    <a class="chip <?php echo e(request('stage') === $s->value ? 'on' : ''); ?>" href="<?php echo e(route('orders.index', array_merge($f, ['stage' => $s->value]))); ?>"><?php echo e($s->shortLabel()); ?> <span class="n"><?php echo e($counts[$s->value] ?? 0); ?></span></a>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <?php if($orders->isEmpty()): ?>
            <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'search','title' => 'No orders match these filters']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'search','title' => 'No orders match these filters']); ?>Loosen a filter, or <a href="<?php echo e(route('orders.index')); ?>">start again with all orders</a>. <?php echo $__env->renderComponent(); ?>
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
                <thead>
                <tr>
                    <?php ($sortLink = fn ($col) => route('orders.index', array_merge(request()->query(), ['sort' => $col, 'dir' => request('sort') === $col && request('dir') === 'desc' ? 'asc' : 'desc']))); ?>
                    <th class="sort"><a class="text-reset" href="<?php echo e($sortLink('number')); ?>">Order <?php if(request('sort') === 'number'): ?><i class="fa-solid fa-arrow-<?php echo e(request('dir') === 'asc' ? 'up' : 'down'); ?>"></i><?php endif; ?></a></th>
                    <th>Client</th>
                    <th>Agent</th>
                    <th>Stage</th>
                    <?php if($showFinance): ?>
                        <th class="t-right sort"><a class="text-reset" href="<?php echo e($sortLink('total')); ?>">Value <?php if(request('sort') === 'total'): ?><i class="fa-solid fa-arrow-<?php echo e(request('dir') === 'asc' ? 'up' : 'down'); ?>"></i><?php endif; ?></a></th>
                        <th class="t-right">Paid</th>
                    <?php endif; ?>
                    <th class="t-right sort"><a class="text-reset" href="<?php echo e($sortLink('due_date')); ?>">Due <?php if(request('sort') === 'due_date'): ?><i class="fa-solid fa-arrow-<?php echo e(request('dir') === 'asc' ? 'up' : 'down'); ?>"></i><?php endif; ?></a></th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><a class="row-link mono" href="<?php echo e(route('orders.show', $o)); ?>"><?php echo e($o->number); ?></a><div class="text-muted small-2"><?php echo e($o->title); ?></div></td>
                        <td><?php echo e($o->client->name); ?></td>
                        <td><span class="avatar sm" title="<?php echo e($o->salesAgent->name); ?>"><?php echo e($o->salesAgent->initials()); ?></span></td>
                        <td><?php if (isset($component)) { $__componentOriginalffa38089de634de26ca38112e1f67dd1 = $component; } ?>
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
<?php endif; ?></td>
                        <?php if($showFinance): ?>
                            <td class="t-right num"><?php echo e(Money::format($o->total)); ?></td>
                            <td class="t-right num text-muted"><?php echo e($o->paidPercent()); ?>%</td>
                        <?php endif; ?>
                        <td class="t-right num <?php echo e($o->isLate() ? 'text-danger' : ($o->stage->isOpen() ? '' : 'text-muted')); ?>"><?php echo e($o->due_date->format('j M')); ?></td>
                        <td class="t-right">
                            <div class="d-inline-flex gap-1">
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('update', $o)): ?>
                                <a href="<?php echo e(route('orders.edit', $o)); ?>" class="btn btn-ghost btn-sm" aria-label="Edit <?php echo e($o->number); ?>"><i class="fa-regular fa-pen-to-square"></i></a>
                            <?php endif; ?>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('cancel', $o)): ?>
                                <button type="button" class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#cancelOrder<?php echo e($o->id); ?>" aria-label="Cancel <?php echo e($o->number); ?>" title="Cancel"><i class="fa-solid fa-ban"></i></button>
                            <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('cancel', $o)): ?>
                    <?php $__env->startPush('modals'); ?>
                    <div class="modal fade" id="cancelOrder<?php echo e($o->id); ?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?php echo e(route('orders.cancel', $o)); ?>"><?php echo csrf_field(); ?>
                        <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Cancel <?php echo e($o->number); ?>?</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                        <div class="modal-body">
                            <p class="text-muted">Reserved materials will be released. This cannot be undone.</p>
                            <label class="form-label">Reason</label>
                            <textarea class="form-control" name="reason" rows="2" maxlength="200" required></textarea>
                        </div>
                        <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Keep order</button><button class="btn btn-primary">Cancel order</button></div>
                    </form></div></div>
                    <?php $__env->stopPush(); ?>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal1667981b6c071c5a4f4cc9ecb2627444 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1667981b6c071c5a4f4cc9ecb2627444 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pager','data' => ['paginator' => $orders,'noun' => 'orders']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pager'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($orders),'noun' => 'orders']); ?>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/orders/index.blade.php ENDPATH**/ ?>