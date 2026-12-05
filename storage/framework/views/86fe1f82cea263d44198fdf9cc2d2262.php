<?php use App\Support\Money; ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Clients','crumbs' => ['Directory', 'Clients']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => 'Clients','lead' => $clients->total().' client accounts.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Clients','lead' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients->total().' client accounts.')]); ?>
         <?php $__env->slot('actions', null, []); ?> <?php if($canManage): ?><a href="<?php echo e(route('clients.create')); ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Add client</a><?php endif; ?> <?php $__env->endSlot(); ?>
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
            <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="<?php echo e(request('q')); ?>" placeholder="Client, contact or email" aria-label="Search clients"></div>
            <?php if($canManage): ?>
                <div class="btn-group ms-auto" role="group">
                    <a href="<?php echo e(request()->fullUrlWithQuery(['trashed' => null])); ?>" class="btn btn-sm <?php echo e($trashed ? 'btn-line' : 'btn-primary'); ?>">Active</a>
                    <a href="<?php echo e(request()->fullUrlWithQuery(['trashed' => 1])); ?>" class="btn btn-sm <?php echo e($trashed ? 'btn-primary' : 'btn-line'); ?>">Deleted</a>
                </div>
            <?php endif; ?>
            <select class="form-select <?php echo e($canManage ? '' : 'ms-auto'); ?>" style="max-width:180px" name="sort" aria-label="Sort"><option value="">A–Z</option><option value="recent" <?php if(request('sort') === 'recent'): echo 'selected'; endif; ?>>Newest first</option></select>
        </form>
        <?php if($clients->isEmpty()): ?>
            <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'search','title' => ''.e($trashed ? 'No deleted clients' : 'No clients match').'']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'search','title' => ''.e($trashed ? 'No deleted clients' : 'No clients match').'']); ?><?php echo e($trashed ? 'Clients you delete will show up here, ready to restore.' : 'Try part of the name, or search by the contact person instead.'); ?> <?php echo $__env->renderComponent(); ?>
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
            <thead><tr><th>Client</th><th>Contact</th><th>Phone</th><th class="t-right">Orders</th><th class="t-right">Open</th><?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('invoices.view')): ?><th class="t-right">Outstanding, UGX</th><?php endif; ?> <?php if($canManage): ?><th class="t-right">Actions</th><?php endif; ?></tr></thead>
            <tbody>
            <?php $__currentLoopData = $clients; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr><td><div class="d-flex align-items-center gap-2"><span class="avatar sm"><?php echo e($c->initials()); ?></span>
                    <?php if($trashed): ?><span class="text-muted"><?php echo e($c->name); ?></span><?php else: ?><a class="row-link" href="<?php echo e(route('clients.show', $c)); ?>"><?php echo e($c->name); ?></a><?php endif; ?>
                    </div></td>
                    <td><?php echo e($c->contact_name); ?><div class="small-2 text-muted"><?php echo e($c->contact_role); ?></div></td>
                    <td class="num small"><?php echo e($c->phone); ?></td>
                    <td class="t-right num"><?php echo e($c->orders_count); ?></td><td class="t-right num"><?php echo e($c->open_orders_count); ?></td>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('invoices.view')): ?><td class="t-right num <?php echo e($c->outstanding ? 'fw-semibold' : 'text-muted'); ?>"><?php echo e(Money::format($c->outstanding)); ?></td><?php endif; ?>
                    <?php if($canManage): ?>
                        <td class="t-right">
                            <div class="d-inline-flex gap-1">
                            <?php if($trashed): ?>
                                <form method="post" action="<?php echo e(route('clients.restore', $c)); ?>" onsubmit="return confirm('Restore <?php echo e($c->name); ?>?')"><?php echo csrf_field(); ?><button class="btn btn-sm btn-line" aria-label="Restore <?php echo e($c->name); ?>" title="Restore"><i class="fa-solid fa-rotate-left"></i></button></form>
                            <?php else: ?>
                                <a href="<?php echo e(route('clients.edit', $c)); ?>" class="btn btn-sm btn-line" aria-label="Edit <?php echo e($c->name); ?>" title="Edit"><i class="fa-solid fa-pen"></i></a>
                                <form method="post" action="<?php echo e(route('clients.destroy', $c)); ?>" onsubmit="return confirm('Delete <?php echo e($c->name); ?>? This can be restored later from the Deleted filter.')"><?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?><button class="btn btn-sm btn-line" aria-label="Delete <?php echo e($c->name); ?>" title="Delete"><i class="fa-solid fa-trash-can"></i></button></form>
                            <?php endif; ?>
                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        </div>
        <?php endif; ?>
        <?php if (isset($component)) { $__componentOriginal1667981b6c071c5a4f4cc9ecb2627444 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1667981b6c071c5a4f4cc9ecb2627444 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pager','data' => ['paginator' => $clients,'noun' => 'clients']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pager'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($clients),'noun' => 'clients']); ?>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/clients/index.blade.php ENDPATH**/ ?>