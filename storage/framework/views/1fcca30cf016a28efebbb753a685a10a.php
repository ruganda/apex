<?php use App\Support\Money; ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Product lines','crumbs' => ['Directory', 'Product lines']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => 'Product lines','lead' => 'Categories, standard products, their prices, bench-hour estimates and bills of materials.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Product lines','lead' => 'Categories, standard products, their prices, bench-hour estimates and bills of materials.']); ?>
         <?php $__env->slot('actions', null, []); ?> <a href="<?php echo e(route('products.create')); ?>" class="btn btn-primary"><i class="fa-solid fa-plus me-2"></i>Add product</a> <?php $__env->endSlot(); ?>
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
        <div class="col-xl-3 reveal d1">
            <nav class="panel rep-list mb-3">
                <a href="<?php echo e(route('catalogue.index')); ?>" class="<?php echo e(request('category') ? '' : 'on'); ?>"><div class="fw-medium">All product lines</div><div class="d"><?php echo e($categories->sum('products_count')); ?> products</div></a>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rep-row <?php echo e(request('category') == $c->id ? 'on' : ''); ?>">
                        <a href="<?php echo e(route('catalogue.index', ['category' => $c->id])); ?>" class="stretched-link"><div class="fw-medium"><?php echo e($c->name); ?></div><div class="d"><?php echo e($c->products_count); ?> products · <?php echo e($c->description); ?></div></a>
                        <div class="rep-row-actions">
                            <button type="button" class="btn btn-ghost btn-sm" data-bs-toggle="collapse" data-bs-target="#cat-edit-<?php echo e($c->id); ?>" aria-label="Edit <?php echo e($c->name); ?>"><i class="fa-regular fa-pen-to-square"></i></button>
                            <form method="post" action="<?php echo e(route('categories.destroy', $c)); ?>" onsubmit="return confirm('Delete <?php echo e($c->name); ?>? This only works while it has no products in it.')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button class="btn btn-ghost btn-sm" aria-label="Delete <?php echo e($c->name); ?>" title="Delete"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </div>
                    </div>
                    <div class="collapse rep-edit" id="cat-edit-<?php echo e($c->id); ?>">
                        <form method="post" action="<?php echo e(route('categories.update', $c)); ?>">
                            <?php echo csrf_field(); ?> <?php echo method_field('PUT'); ?>
                            <input class="form-control form-control-sm mb-2" name="name" value="<?php echo e(old('name', $c->name)); ?>" placeholder="Name" required aria-label="Name">
                            <input class="form-control form-control-sm mb-2" name="description" value="<?php echo e(old('description', $c->description)); ?>" placeholder="Short description" aria-label="Description">
                            <button class="btn btn-line btn-sm w-100">Save changes</button>
                        </form>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
            <?php $__errorArgs = ['category'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><div class="alert alert-danger small py-2 px-3"><?php echo e($message); ?></div><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            <form method="post" action="<?php echo e(route('categories.store')); ?>" class="panel panel-body"><?php echo csrf_field(); ?>
                <div class="small fw-medium mb-2">New product line</div>
                <input class="form-control mb-2" name="name" placeholder="Name" required aria-label="Name">
                <input class="form-control mb-2" name="description" placeholder="Short description" aria-label="Description">
                <button class="btn btn-line w-100">Add</button>
            </form>
        </div>
        <div class="col-xl-9 reveal d2">
            <section class="panel">
                <form class="filterbar" method="get" data-autosubmit>
                    <?php if(request('category')): ?><input type="hidden" name="category" value="<?php echo e(request('category')); ?>"><?php endif; ?>
                    <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="<?php echo e(request('q')); ?>" placeholder="Product or code" aria-label="Search products"></div>
                </form>
                <div class="table-responsive">
                <table class="table table-hover">
                    <thead><tr><th>Product</th><th>Line</th><th class="t-right">Base price, UGX</th><th class="t-right">Bench h</th><th>Materials</th><th></th></tr></thead>
                    <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="<?php echo e($p->is_active ? '' : 'text-muted'); ?>"><td><div class="fw-medium"><?php echo e($p->name); ?> <?php if (! ($p->is_active)): ?><span class="tag ms-1">inactive</span><?php endif; ?></div><div class="small-2 text-muted"><span class="mono"><?php echo e($p->code); ?></span> · <?php echo e($p->description); ?></div></td>
                            <td><?php echo e($p->category->name); ?></td><td class="t-right num"><?php echo e(Money::format($p->base_price)); ?></td><td class="t-right num"><?php echo e($p->bench_hours); ?></td>
                            <td class="small-2 text-muted"><?php $__empty_2 = true; $__currentLoopData = $p->materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_2 = false; ?><span class="text-nowrap me-2"><?php if (isset($component)) { $__componentOriginal332ce3100d9092302ca0878dcd849433 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal332ce3100d9092302ca0878dcd849433 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.swatch','data' => ['name' => $m->name,'class' => 'me-1']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('swatch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($m->name),'class' => 'me-1']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $attributes = $__attributesOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__attributesOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $component = $__componentOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__componentOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?><?php echo e($m->name); ?> × <?php echo e(rtrim(rtrim(number_format($m->pivot->qty_per_unit, 3), '0'), '.')); ?></span><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_2): ?> — <?php endif; ?></td>
                            <td class="t-right">
                                <div class="d-inline-flex gap-1">
                                <a href="<?php echo e(route('products.edit', $p)); ?>" class="btn btn-ghost btn-sm" aria-label="Edit <?php echo e($p->name); ?>"><i class="fa-regular fa-pen-to-square"></i></a>
                                <form method="post" action="<?php echo e(route('products.status', $p)); ?>" onsubmit="return confirm('<?php echo e($p->is_active ? 'Deactivate' : 'Reactivate'); ?> <?php echo e($p->name); ?>?')">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                    <button class="btn btn-ghost btn-sm" aria-label="<?php echo e($p->is_active ? 'Deactivate' : 'Reactivate'); ?> <?php echo e($p->name); ?>" title="<?php echo e($p->is_active ? 'Deactivate' : 'Reactivate'); ?>">
                                        <i class="fa-solid <?php echo e($p->is_active ? 'fa-box-archive' : 'fa-rotate-left'); ?>"></i>
                                    </button>
                                </form>
                                </div>
                            </td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="6" class="empty-cell"><?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'drawer','title' => 'No products in this line yet','compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'drawer','title' => 'No products in this line yet','compact' => true]); ?>Add standard products so sales can quote them in a click. <?php echo $__env->renderComponent(); ?>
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
                <?php if (isset($component)) { $__componentOriginal1667981b6c071c5a4f4cc9ecb2627444 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1667981b6c071c5a4f4cc9ecb2627444 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pager','data' => ['paginator' => $products,'noun' => 'products']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pager'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($products),'noun' => 'products']); ?>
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
        </div>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/catalogue/index.blade.php ENDPATH**/ ?>