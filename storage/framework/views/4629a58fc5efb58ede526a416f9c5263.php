<?php use App\Support\Money; ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => $client->name,'crumbs' => [['Clients', route('clients.index')], $client->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => $client->name,'lead' => collect([$client->address, $client->tin ? 'TIN '.$client->tin : null])->filter()->implode(' · ')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($client->name),'lead' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(collect([$client->address, $client->tin ? 'TIN '.$client->tin : null])->filter()->implode(' · '))]); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <?php if($canManage): ?><a href="<?php echo e(route('clients.edit', $client)); ?>" class="btn btn-line"><i class="fa-regular fa-pen-to-square me-2"></i>Edit</a><?php endif; ?>
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('orders.create')): ?><a href="<?php echo e(route('orders.create')); ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>New order</a><?php endif; ?>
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
    <div class="row g-4">
        <div class="col-xl-8 reveal d1">
            <section class="panel mb-4">
                <div class="panel-head"><h2>Orders</h2><span class="meta"><?php echo e($orders->total()); ?></span></div>
                <table class="table table-hover">
                    <thead><tr><th>Order</th><th>Stage</th><?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('invoices.view')): ?><th class="t-right">Value</th><?php endif; ?><th class="t-right">Due</th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr><td><a class="row-link mono" href="<?php echo e(route('orders.show', $o)); ?>"><?php echo e($o->number); ?></a><div class="small-2 text-muted"><?php echo e($o->title); ?></div></td><td><?php if (isset($component)) { $__componentOriginalffa38089de634de26ca38112e1f67dd1 = $component; } ?>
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
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('invoices.view')): ?><td class="t-right num"><?php echo e(Money::format($o->total)); ?></td><?php endif; ?><td class="t-right num"><?php echo e($o->due_date->format('j M Y')); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="empty-cell"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'drawer','title' => 'No orders yet','compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'drawer','title' => 'No orders yet','compact' => true]); ?>When this client places an order it will show up here. <?php echo $__env->renderComponent(); ?>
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
            <?php if($invoices->isNotEmpty()): ?>
            <section class="panel">
                <div class="panel-head"><h2>Recent invoices</h2></div>
                <table class="table">
                    <thead><tr><th>Invoice</th><th>Status</th><th class="t-right">Total</th><th class="t-right">Balance</th></tr></thead>
                    <tbody><?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><a class="mono" href="<?php echo e(route('invoices.show', $i)); ?>"><?php echo e($i->number); ?></a></td><td><span class="status <?php echo e($i->isOverdue() ? 's-overdue' : $i->status->css()); ?>"><?php echo e($i->isOverdue() ? 'Overdue' : $i->status->label()); ?></span></td><td class="t-right num"><?php echo e(Money::format($i->total)); ?></td><td class="t-right num"><?php echo e(Money::format($i->balance())); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody>
                </table>
            </section>
            <?php endif; ?>
        </div>
        <aside class="col-xl-4 reveal d2">
            <section class="panel mb-4">
                <div class="panel-head"><h3>Contact</h3></div>
                <div class="panel-body"><dl class="dl" style="grid-template-columns:80px 1fr">
                    <dt>Name</dt><dd><?php echo e($client->contact_name ?? '—'); ?><div class="small-2 text-muted"><?php echo e($client->contact_role); ?></div></dd>
                    <dt>Email</dt><dd><?php echo e($client->email ?? '—'); ?></dd><dt>Phone</dt><dd><?php echo e($client->phone ?? '—'); ?></dd>
                </dl><?php if($client->notes): ?><p class="small mt-3 mb-0" style="white-space:pre-line"><?php echo e($client->notes); ?></p><?php endif; ?></div>
            </section>
            <section class="panel">
                <div class="panel-head"><h3>Portal access</h3></div>
                <?php $__empty_1 = true; $__currentLoopData = $portalUsers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pu): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="d-flex align-items-center gap-2 px-3 py-2 border-bottom"><span class="avatar sm"><?php echo e($pu->initials()); ?></span><div><div><?php echo e($pu->name); ?></div><div class="small-2 text-muted"><?php echo e($pu->email); ?> · <?php echo e($pu->last_seen_at ? 'last seen '.$pu->last_seen_at->diffForHumans() : 'never signed in'); ?></div></div></div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="px-3 py-3 small text-muted">Nobody at <?php echo e($client->name); ?> can sign in yet.</div>
                <?php endif; ?>
                <?php if($canManage): ?>
                <form method="post" action="<?php echo e(route('clients.invite', $client)); ?>" class="panel-body"><?php echo csrf_field(); ?>
                    <div class="small fw-medium mb-2">Give a contact portal access</div>
                    <input class="form-control mb-2" name="name" placeholder="Name" value="<?php echo e(old('name', $client->contact_name)); ?>" required aria-label="Contact name">
                    <input class="form-control mb-2" type="email" name="email" placeholder="Email" value="<?php echo e(old('email')); ?>" required aria-label="Contact email">
                    <button class="btn btn-line w-100">Create login and email a link</button>
                    <div class="form-text">They can see only <?php echo e($client->name); ?>'s orders, invoices, receipts and drawings.</div>
                </form>
                <?php endif; ?>
            </section>
        </aside>
    </div>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/clients/show.blade.php ENDPATH**/ ?>