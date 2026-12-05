<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Materials','crumbs' => ['Operations', 'Materials']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => 'Materials','lead' => 'Stock on hand, what is reserved for open orders, and what is free to promise.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Materials','lead' => 'Stock on hand, what is reserved for open orders, and what is free to promise.']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <?php if($canManage): ?><button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#newMaterial"><i class="fa-solid fa-plus me-2"></i>Add material</button><?php endif; ?>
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
    <?php $__errorArgs = ['material'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="alert alert-danger"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
    <section class="panel reveal d1">
        <form class="filterbar" method="get" data-autosubmit>
            <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="<?php echo e(request('q')); ?>" placeholder="Material or SKU" aria-label="Search materials"></div>
            <a class="chip <?php echo e(request('filter') !== 'low' ? 'on' : ''); ?>" href="<?php echo e(route('materials.index', ['q' => request('q')])); ?>">All</a>
            <a class="chip <?php echo e(request('filter') === 'low' ? 'on' : ''); ?>" href="<?php echo e(route('materials.index', ['q' => request('q'), 'filter' => 'low'])); ?>">At or below reorder level <span class="n"><?php echo e($lowCount); ?></span></a>
        </form>
        <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Material</th><th>SKU</th><th class="t-right">In stock</th><th class="t-right">Reserved</th><th class="t-right">Free</th><th style="width:180px">Free vs. reorder level</th><th class="t-right">Orders</th><?php if($canManage): ?><th></th><?php endif; ?></tr></thead>
            <tbody>
            <?php ($fmt = fn ($n) => rtrim(rtrim(number_format($n, 2), '0'), '.')); ?>
            <?php $__empty_1 = true; $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php ($pct = $m->reorder_level > 0 ? min(100, $m->freeQty() / ($m->reorder_level * 3) * 100) : 100); ?>
                <tr>
                    <td class="fw-medium"><?php if (isset($component)) { $__componentOriginal332ce3100d9092302ca0878dcd849433 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal332ce3100d9092302ca0878dcd849433 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.swatch','data' => ['name' => $m->name,'class' => 'lg me-2 align-middle']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('swatch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($m->name),'class' => 'lg me-2 align-middle']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $attributes = $__attributesOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__attributesOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $component = $__componentOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__componentOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?><?php echo e($m->name); ?></td><td class="mono small text-muted"><?php echo e($m->sku); ?></td>
                    <td class="t-right num"><?php echo e($fmt($m->stock_qty)); ?> <span class="text-muted small-2"><?php echo e($m->unit); ?></span></td>
                    <td class="t-right num"><?php echo e($fmt($m->reserved_qty)); ?></td>
                    <td class="t-right num fw-semibold <?php echo e($m->isLow() ? 'text-danger' : ''); ?>"><?php echo e($fmt($m->freeQty())); ?></td>
                    <td><div class="load"><div class="bar <?php echo e($m->isLow() ? 'over' : ($pct < 50 ? 'hi' : '')); ?>"><span style="width:<?php echo e($pct); ?>%"></span></div></div>
                        <div class="small-2 text-muted">reorder at <?php echo e($fmt($m->reorder_level)); ?></div></td>
                    <td class="t-right num"><?php echo e($m->open_reservations); ?></td>
                    <?php if($canManage): ?>
                    <td class="t-right">
                        <div class="d-inline-flex gap-1">
                        <button class="btn btn-line btn-sm" data-bs-toggle="collapse" data-bs-target="#adj<?php echo e($m->id); ?>" aria-expanded="false">Adjust</button>
                        <button type="button" class="btn btn-ghost btn-sm" data-bs-toggle="modal" data-bs-target="#editMaterial<?php echo e($m->id); ?>" aria-label="Edit <?php echo e($m->name); ?>"><i class="fa-regular fa-pen-to-square"></i></button>
                        <form method="post" action="<?php echo e(route('materials.destroy', $m)); ?>" onsubmit="return confirm('Delete <?php echo e($m->name); ?>? This only works while it has no reservation history and is not used in a product.')">
                            <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                            <button class="btn btn-ghost btn-sm" aria-label="Delete <?php echo e($m->name); ?>" title="Delete"><i class="fa-solid fa-trash-can"></i></button>
                        </form>
                        </div>
                    </td>
                    <?php endif; ?>
                </tr>
                <?php if($canManage): ?>
                <tr class="collapse" id="adj<?php echo e($m->id); ?>"><td colspan="8" class="bg-body-tertiary">
                    <form method="post" action="<?php echo e(route('materials.adjust', $m)); ?>" class="row g-2 align-items-end"><?php echo csrf_field(); ?> <?php echo method_field('patch'); ?>
                        <div class="col-sm-3"><label class="form-label">Change (<?php echo e($m->unit); ?>)</label><input class="form-control form-control-sm num" name="change" placeholder="+50 received or −2 written off" required></div>
                        <div class="col-sm-3"><label class="form-label">Reorder level</label><input class="form-control form-control-sm num" name="reorder_level" value="<?php echo e($fmt($m->reorder_level)); ?>"></div>
                        <div class="col-sm-2"><button class="btn btn-primary btn-sm">Save</button></div>
                    </form>
                </td></tr>
                <?php $__env->startPush('modals'); ?>
                <div class="modal fade" id="editMaterial<?php echo e($m->id); ?>" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?php echo e(route('materials.update', $m)); ?>"><?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                    <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Edit material</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body row g-3">
                        <div class="col-8"><label class="form-label">Name</label><input class="form-control" name="name" value="<?php echo e($m->name); ?>" required></div>
                        <div class="col-4"><label class="form-label">SKU</label><input class="form-control" name="sku" value="<?php echo e($m->sku); ?>" required></div>
                        <div class="col-4"><label class="form-label">Unit</label><input class="form-control" name="unit" value="<?php echo e($m->unit); ?>" required></div>
                        <div class="col-8"><label class="form-label">Unit cost, UGX</label><input class="form-control num" name="unit_cost" value="<?php echo e($m->unit_cost); ?>"></div>
                    </div>
                    <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Save</button></div>
                </form></div></div>
                <?php $__env->stopPush(); ?>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="8" class="empty-cell"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'search','title' => 'No materials match']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'search','title' => 'No materials match']); ?>Search by name (walnut, mesh) or by SKU. <?php echo $__env->renderComponent(); ?>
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
    </section>

    <?php if($canManage): ?>
    <?php $__env->startPush('modals'); ?>
    <div class="modal fade" id="newMaterial" tabindex="-1"><div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="post" action="<?php echo e(route('materials.store')); ?>"><?php echo csrf_field(); ?>
        <div class="modal-header border-0 pb-0"><h5 class="serif m-0" style="font-size:1.5rem">Add material</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body row g-3">
            <div class="col-8"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
            <div class="col-4"><label class="form-label">SKU</label><input class="form-control" name="sku" required></div>
            <div class="col-4"><label class="form-label">Unit</label><input class="form-control" name="unit" placeholder="m², pc, sheet" required></div>
            <div class="col-4"><label class="form-label">Opening stock</label><input class="form-control num" name="stock_qty" value="0" required></div>
            <div class="col-4"><label class="form-label">Reorder level</label><input class="form-control num" name="reorder_level" value="0" required></div>
            <div class="col-6"><label class="form-label">Unit cost, UGX</label><input class="form-control num" name="unit_cost"></div>
        </div>
        <div class="modal-footer border-0 pt-0"><button type="button" class="btn btn-ghost" data-bs-dismiss="modal">Cancel</button><button class="btn btn-primary">Add</button></div>
    </form></div></div>
    <?php $__env->stopPush(); ?>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/materials/index.blade.php ENDPATH**/ ?>