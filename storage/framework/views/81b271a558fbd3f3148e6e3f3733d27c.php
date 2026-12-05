<?php use App\Enums\OrderStage; $u = auth()->user(); ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => $scope === 'mine' ? 'My bench' : 'Workshop','crumbs' => ['Operations', $scope === 'mine' ? 'My bench' : 'Workshop']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['eyebrow' => $scope === 'mine' ? trim(($u->team ? $u->team.' · ' : '').$u->name) : 'All benches','title' => $scope === 'mine' ? 'My bench' : 'Workshop','lead' => 'Drag a job to the next column, or open it for the drawing, specification and hours.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($scope === 'mine' ? trim(($u->team ? $u->team.' · ' : '').$u->name) : 'All benches'),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($scope === 'mine' ? 'My bench' : 'Workshop'),'lead' => 'Drag a job to the next column, or open it for the drawing, specification and hours.']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <?php if($u->can('production.log-hours')): ?>
            <div class="text-end me-3">
                <div class="small-2 text-muted">This week</div>
                <?php ($pct = $capacity ? round($weekHours / $capacity * 100) : 0); ?>
                <div class="load" style="width:200px"><div class="bar <?php echo e($pct > 100 ? 'over' : ($pct > 85 ? 'hi' : '')); ?>"><span style="width:<?php echo e(min(100, $pct)); ?>%"></span></div><span class="pct"><?php echo e(rtrim(rtrim(number_format($weekHours, 1), '0'), '.')); ?>h</span></div>
            </div>
            <?php endif; ?>
            <?php if($canSeeAll): ?>
                <div class="segmented"><a href="<?php echo e(route('workshop.index', ['view' => 'mine'])); ?>" class="btn <?php echo e($scope === 'mine' ? 'on' : ''); ?>">Mine</a><a href="<?php echo e(route('workshop.index')); ?>" class="btn <?php echo e($scope === 'all' ? 'on' : ''); ?>">Whole workshop</a></div>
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

    <div class="board reveal d1" id="board" style="grid-template-columns:repeat(<?php echo e($lanes->count()); ?>,minmax(230px,1fr))" data-transitions='<?php echo json_encode($transitions, 15, 512) ?>'>
        <?php $__currentLoopData = $lanes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $lane): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="lane" data-stage="<?php echo e($lane['stage']->value); ?>" data-label="<?php echo e($lane['stage']->label()); ?>">
                <div class="lane-head"><span class="status <?php echo e($lane['stage']->css()); ?>"><?php echo e($lane['stage'] === OrderStage::DesignApproved ? 'To start' : $lane['stage']->label()); ?></span><span class="n ms-auto"><?php echo e($lane['orders']->count()); ?></span></div>
                <?php $__empty_1 = true; $__currentLoopData = $lane['orders']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <article class="job <?php echo e($o->isLate() ? 'flag' : ''); ?>" draggable="<?php echo e(count($transitions[$o->id]) ? 'true' : 'false'); ?>" data-id="<?php echo e($o->id); ?>" data-url="<?php echo e(route('orders.stage', $o)); ?>" data-number="<?php echo e($o->number); ?>">
                        <?php if (isset($component)) { $__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.glyph','data' => ['kind' => \App\Support\Craft::glyphFor($o)]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('glyph'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['kind' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(\App\Support\Craft::glyphFor($o))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892)): ?>
<?php $attributes = $__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892; ?>
<?php unset($__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892)): ?>
<?php $component = $__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892; ?>
<?php unset($__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892); ?>
<?php endif; ?>
                        <div class="ref"><?php echo e($o->number); ?></div>
                        <a class="ttl d-block stretched" href="<?php echo e(route('orders.show', $o)); ?>"><?php echo e($o->title); ?></a>
                        <div class="text-muted small-2"><?php echo e($o->client->name); ?><?php if($scope === 'all' && $o->craftsman): ?> · <?php echo e($o->craftsman->name); ?><?php endif; ?>
                            <?php if($o->revisions->first()): ?> · rev <?php echo e($o->revisions->first()->revision); ?> <?php echo e(strtolower($o->revisions->first()->status->label())); ?><?php endif; ?></div>
                        <?php if(in_array($o->stage, [OrderStage::InProduction, OrderStage::QualityCheck])): ?>
                            <div class="load mt-2"><div class="bar <?php echo e($o->isLate() ? 'hi' : ''); ?>"><span style="width:<?php echo e($o->progressPercent()); ?>%"></span></div><span class="pct"><?php echo e($o->progressPercent()); ?>%</span></div>
                        <?php endif; ?>
                        <?php if($o->reservations->isNotEmpty()): ?>
                            <div class="swatches mt-2" title="Materials"><?php $__currentLoopData = $o->reservations->pluck('material')->unique('id')->take(6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if (isset($component)) { $__componentOriginal332ce3100d9092302ca0878dcd849433 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal332ce3100d9092302ca0878dcd849433 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.swatch','data' => ['name' => $m->name]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('swatch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($m->name)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $attributes = $__attributesOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__attributesOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $component = $__componentOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__componentOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></div>
                        <?php endif; ?>
                        <div class="foot"><span class="due <?php echo e($o->isLate() || $o->isDueSoon() ? 'late' : ''); ?>"><i class="fa-regular fa-clock me-1"></i>Due <?php echo e($o->due_date->format('j M')); ?></span>
                            <span class="ms-auto"><?php echo e(in_array($o->stage, [OrderStage::Design, OrderStage::DesignApproved]) ? 'est. '.$o->bench_hours.'h' : rtrim(rtrim(number_format($o->loggedHours(), 1), '0'), '.').' / '.$o->bench_hours.'h'); ?></span></div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="text-muted small-2 px-2 py-3">Nothing here.</div>
                <?php endif; ?>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <p class="text-muted small-2 mt-3">You can only move jobs to stages your role allows. Drops that are not allowed snap back.</p>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/workshop/index.blade.php ENDPATH**/ ?>