<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Schedule','crumbs' => ['Operations', 'Schedule']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => 'Production schedule','lead' => 'Planned bench hours per craftsman, from each job\'s remaining estimate spread over its bench window.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Production schedule','lead' => 'Planned bench hours per craftsman, from each job\'s remaining estimate spread over its bench window.']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('schedule.index', ['from' => $from->subWeeks($weeks)->toDateString(), 'weeks' => $weeks])); ?>" class="btn btn-line" aria-label="Earlier"><i class="fa-solid fa-chevron-left"></i></a>
            <a href="<?php echo e(route('schedule.index', ['weeks' => $weeks])); ?>" class="btn btn-line">This week</a>
            <a href="<?php echo e(route('schedule.index', ['from' => $from->addWeeks($weeks)->toDateString(), 'weeks' => $weeks])); ?>" class="btn btn-line" aria-label="Later"><i class="fa-solid fa-chevron-right"></i></a>
            <div class="segmented"><?php $__currentLoopData = [1, 2, 4]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $w): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><a class="btn <?php echo e($weeks === $w ? 'on' : ''); ?>" href="<?php echo e(route('schedule.index', ['from' => $from->toDateString(), 'weeks' => $w])); ?>"><?php echo e($w); ?>w</a><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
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
        <div class="panel-head"><h2>Bench load</h2><span class="meta"><?php echo e($from->format('j M')); ?> – <?php echo e(end($grid['dates'])->format('j M Y')); ?></span>
            <div class="tail small-2 text-muted d-flex gap-3">
                <span><span class="d-inline-block align-middle me-1" style="width:10px;height:10px;border-radius:2px;background:var(--heat-1)"></span>light</span>
                <span><span class="d-inline-block align-middle me-1" style="width:10px;height:10px;border-radius:2px;background:var(--ink-2)"></span>full</span>
                <span><span class="d-inline-block align-middle me-1" style="width:10px;height:10px;border-radius:2px;background:var(--danger)"></span>over capacity</span>
            </div></div>
        <div class="panel-body table-responsive">
            <div class="capgrid" style="grid-template-columns:170px repeat(<?php echo e(count($grid['dates'])); ?>,minmax(26px,1fr));min-width:<?php echo e(200 + count($grid['dates']) * 30); ?>px">
                <div></div>
                <?php $__currentLoopData = $grid['dates']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="h <?php echo e($d->isToday() ? 'fw-bold text-body' : ''); ?>" title="<?php echo e($d->format('D j M')); ?>"><?php echo e($d->format('D')[0]); ?><br><?php echo e($d->format('j')); ?></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php $__currentLoopData = $grid['rows']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="who"><span class="avatar sm"><?php echo e($row['user']->initials()); ?></span><span class="text-truncate"><?php echo e($row['user']->name); ?><span class="d-block small-2 text-muted text-truncate"><?php echo e($row['user']->team); ?></span></span></div>
                    <?php $__currentLoopData = $row['cells']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><div class="c" data-l="<?php echo e($c['level']); ?>" title="<?php echo e($row['user']->name); ?> · <?php echo e($c['date']->format('D j M')); ?> · <?php echo e($c['hours']); ?>h planned"></div><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>

    <div class="row g-4">
        <?php if($canAllocate): ?>
        <div class="col-xl-6 reveal d2">
            <section class="panel">
                <div class="panel-head"><h2>Needs allocation</h2><span class="meta"><?php echo e($unallocated->count()); ?> orders</span></div>
                <?php $__empty_1 = true; $__currentLoopData = $unallocated; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <form method="post" action="<?php echo e(route('orders.allocate', $o)); ?>" class="px-3 py-3 <?php echo e($loop->last ? '' : 'border-bottom'); ?>"><?php echo csrf_field(); ?> <?php echo method_field('patch'); ?>
                        <div class="d-flex mb-2"><div><a href="<?php echo e(route('orders.show', $o)); ?>" class="mono small"><?php echo e($o->number); ?></a> <span class="fw-medium ms-1"><?php echo e($o->title); ?></span><div class="text-muted small-2"><?php echo e($o->client->name); ?> · <?php echo e($o->bench_hours); ?>h · due <?php echo e($o->due_date->format('j M')); ?></div></div><?php if (isset($component)) { $__componentOriginalffa38089de634de26ca38112e1f67dd1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalffa38089de634de26ca38112e1f67dd1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.stage','data' => ['stage' => $o->stage,'class' => 'ms-auto small']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('stage'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['stage' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($o->stage),'class' => 'ms-auto small']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalffa38089de634de26ca38112e1f67dd1)): ?>
<?php $attributes = $__attributesOriginalffa38089de634de26ca38112e1f67dd1; ?>
<?php unset($__attributesOriginalffa38089de634de26ca38112e1f67dd1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalffa38089de634de26ca38112e1f67dd1)): ?>
<?php $component = $__componentOriginalffa38089de634de26ca38112e1f67dd1; ?>
<?php unset($__componentOriginalffa38089de634de26ca38112e1f67dd1); ?>
<?php endif; ?></div>
                        <div class="row g-2">
                            <div class="col-sm-3"><select class="form-select form-select-sm" name="designer_id" aria-label="Designer"><option value="">Designer…</option><?php $__currentLoopData = $designers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $d): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($d->id); ?>" <?php if($o->designer_id === $d->id): echo 'selected'; endif; ?>><?php echo e($d->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                            <div class="col-sm-3"><select class="form-select form-select-sm" name="craftsman_id" aria-label="Craftsman"><option value="">Craftsman…</option><?php $__currentLoopData = $craftsmen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($c->id); ?>" <?php if($o->craftsman_id === $c->id): echo 'selected'; endif; ?>><?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></select></div>
                            <div class="col-sm-2"><input type="date" class="form-control form-control-sm" name="production_start" aria-label="Start" value="<?php echo e($o->production_start?->toDateString()); ?>"></div>
                            <div class="col-sm-2"><input type="date" class="form-control form-control-sm" name="production_end" aria-label="End" value="<?php echo e($o->production_end?->toDateString()); ?>"></div>
                            <div class="col-sm-2"><button class="btn btn-line btn-sm w-100">Assign</button></div>
                        </div>
                    </form>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'bench','title' => 'Everyone is allocated','compact' => true]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'bench','title' => 'Everyone is allocated','compact' => true]); ?>Every open order has a designer and a craftsman. Nice work. <?php echo $__env->renderComponent(); ?>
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
            </section>
        </div>
        <?php endif; ?>
        <div class="<?php echo e($canAllocate ? 'col-xl-6' : 'col-12'); ?> reveal d2">
            <section class="panel">
                <div class="panel-head"><h2>Allocated jobs</h2><span class="meta"><?php echo e($allocated->count()); ?></span></div>
                <div class="table-responsive">
                <table class="table">
                    <thead><tr><th>Order</th><th>Craftsman</th><th>Bench window</th><th class="t-right">Left</th><th class="t-right">Due</th></tr></thead>
                    <tbody>
                    <?php $__currentLoopData = $allocated; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr><td><a class="row-link mono" href="<?php echo e(route('orders.show', $o)); ?>"><?php echo e($o->number); ?></a><div class="small-2 text-muted"><?php echo e($o->title); ?></div></td>
                            <td><?php echo e($o->craftsman->name); ?></td>
                            <td class="num small"><?php echo e($o->production_start ? $o->production_start->format('j M').' – '.($o->production_end ?? $o->due_date)->format('j M') : 'Not set'); ?></td>
                            <td class="t-right num"><?php echo e(round($o->remainingHours())); ?>h</td>
                            <td class="t-right num <?php echo e($o->isLate() ? 'text-danger' : ''); ?>"><?php echo e($o->due_date->format('j M')); ?></td></tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                </div>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/schedule/index.blade.php ENDPATH**/ ?>