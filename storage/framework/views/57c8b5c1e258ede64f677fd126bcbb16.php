<?php use App\Support\Money; use App\Enums\OrderStage; ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Dashboard','crumbs' => ['Overview', 'Dashboard']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['eyebrow' => now()->format('l, j F Y'),'title' => (now()->hour < 12 ? 'Good morning' : (now()->hour < 17 ? 'Good afternoon' : 'Good evening')).', '.auth()->user()->firstName(),'lead' => $dueSoon->count().' open '.\Illuminate\Support\Str::plural('order', $dueSoon->count()).' due in the next 7 days.'.($overloaded->isNotEmpty() ? ' Over capacity this week: '.$overloaded->implode(', ').'.' : '')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['eyebrow' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(now()->format('l, j F Y')),'title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute((now()->hour < 12 ? 'Good morning' : (now()->hour < 17 ? 'Good afternoon' : 'Good evening')).', '.auth()->user()->firstName()),'lead' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($dueSoon->count().' open '.\Illuminate\Support\Str::plural('order', $dueSoon->count()).' due in the next 7 days.'.($overloaded->isNotEmpty() ? ' Over capacity this week: '.$overloaded->implode(', ').'.' : ''))]); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('reports.view')): ?>
                <a href="<?php echo e(route('reports.index')); ?>" class="btn btn-line"><i class="fa-solid fa-arrow-down me-2"></i>Export</a>
            <?php endif; ?>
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

    <section class="kpis mb-4 reveal d1">
        <div class="kpi">
            <div class="label">Booked this month</div>
            <?php if (isset($component)) { $__componentOriginal8a276b1ec577116dee043e0948373057 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a276b1ec577116dee043e0948373057 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.spark','data' => ['values' => $bookedWeekly,'label' => 'Value booked per week, last 12 weeks']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('spark'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['values' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($bookedWeekly),'label' => 'Value booked per week, last 12 weeks']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a276b1ec577116dee043e0948373057)): ?>
<?php $attributes = $__attributesOriginal8a276b1ec577116dee043e0948373057; ?>
<?php unset($__attributesOriginal8a276b1ec577116dee043e0948373057); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a276b1ec577116dee043e0948373057)): ?>
<?php $component = $__componentOriginal8a276b1ec577116dee043e0948373057; ?>
<?php unset($__componentOriginal8a276b1ec577116dee043e0948373057); ?>
<?php endif; ?>
            <div class="value"><span class="unit ms-0 me-1">UGX</span><?php echo e(Money::short($bookedThisMonth)); ?></div>
            <div class="delta">
                <?php if(! is_null($bookedDelta)): ?><span class="<?php echo e($bookedDelta >= 0 ? 'up' : 'down'); ?>"><?php echo e($bookedDelta >= 0 ? '+' : ''); ?><?php echo e($bookedDelta); ?>%</span> vs. same days last month
                <?php else: ?> No bookings last month to compare <?php endif; ?>
            </div>
        </div>
        <div class="kpi">
            <div class="label">Open orders</div>
            <?php if (isset($component)) { $__componentOriginal8a276b1ec577116dee043e0948373057 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8a276b1ec577116dee043e0948373057 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.spark','data' => ['values' => $ordersWeekly,'label' => 'Orders placed per week, last 12 weeks']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('spark'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['values' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($ordersWeekly),'label' => 'Orders placed per week, last 12 weeks']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8a276b1ec577116dee043e0948373057)): ?>
<?php $attributes = $__attributesOriginal8a276b1ec577116dee043e0948373057; ?>
<?php unset($__attributesOriginal8a276b1ec577116dee043e0948373057); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8a276b1ec577116dee043e0948373057)): ?>
<?php $component = $__componentOriginal8a276b1ec577116dee043e0948373057; ?>
<?php unset($__componentOriginal8a276b1ec577116dee043e0948373057); ?>
<?php endif; ?>
            <div class="value"><?php echo e($openCount); ?></div>
            <div class="delta"><?php echo e($awaitingDesign); ?> awaiting design sign-off</div>
        </div>
        <div class="kpi <?php echo e($showFinance && $overdueCount ? 'attn attn-danger' : ''); ?>">
            <div class="label">Outstanding balances</div>
            <?php if($showFinance): ?>
                <div class="value"><span class="unit ms-0 me-1">UGX</span><?php echo e(Money::short($outstanding)); ?></div>
                <div class="delta"><?php if($overdueCount): ?><span class="down">UGX <?php echo e(Money::short($overdueAmount)); ?></span> past due across <?php echo e($overdueCount); ?> <?php echo e(\Illuminate\Support\Str::plural('invoice', $overdueCount)); ?><?php else: ?> Nothing past due <?php endif; ?></div>
            <?php else: ?>
                <div class="value text-muted">—</div><div class="delta">Finance only</div>
            <?php endif; ?>
        </div>
        <?php ($loadPct = $workloadCapacity ? round($workloadHours / $workloadCapacity * 100) : 0); ?>
        <div class="kpi <?php echo e($loadPct > 100 ? 'attn attn-warn' : ''); ?>">
            <div class="label">Workshop load · this week</div>
            <div class="value"><?php echo e($loadPct); ?><span class="unit">%</span></div>
            <div class="delta"><?php echo e(number_format($workloadHours)); ?> of <?php echo e(number_format($workloadCapacity)); ?> bench hours booked</div>
        </div>
    </section>

    <div class="row g-4 mb-4">
        <div class="col-xl-8 reveal d2">
            <section class="panel h-100">
                <div class="panel-head"><h2>Revenue collected</h2><span class="meta"><?php echo e(now()->year); ?>, by month · UGX millions</span></div>
                <div class="panel-body pb-2 position-relative">
                    <?php ($ytd = array_sum($monthly)); ?> <?php ($best = max($monthly)); ?> <?php ($bestM = array_search($best, $monthly)); ?>
                    <div class="d-flex gap-4 mb-3">
                        <div><div class="eyebrow">Year to date</div><div class="serif" style="font-size:1.75rem"><?php echo e(Money::short($ytd)); ?></div></div>
                        <div><div class="eyebrow">Best month</div><div class="serif" style="font-size:1.75rem"><?php echo e($best ? \Carbon\Carbon::create(null, $bestM + 1)->format('M').' · '.Money::short($best) : '—'); ?></div></div>
                    </div>
                    <div class="chart-tip" id="revenueTip" role="status"></div>
                    <svg class="chart w-100" height="210" id="revenueChart" role="img" aria-label="Revenue collected by month"
                         data-labels='["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]'
                         data-values='<?php echo json_encode(array_map(fn ($v) => round($v / 1e6, 1), $monthly)) ?>'
                         data-partial="<?php echo e(now()->month - 1); ?>"></svg>
                </div>
            </section>
        </div>
        <div class="col-xl-4 reveal d2">
            <section class="panel h-100">
                <div class="panel-head"><h2>Production pipeline</h2><span class="meta"><?php echo e($pipelineTotal); ?> open</span>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('production.update-stage')): ?><div class="tail"><a href="<?php echo e(route('workshop.index')); ?>" class="small">Board</a></div><?php endif; ?></div>
                <div class="panel-body pt-2">
                    <ul class="list-unstyled m-0">
                        <?php $__currentLoopData = OrderStage::pipeline(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="py-2 <?php echo e($loop->last ? 'pt-2' : 'border-bottom'); ?>">
                                <a href="<?php echo e(route('orders.index', ['stage' => $s->value])); ?>" class="d-flex mb-1 text-reset text-decoration-none">
                                    <span class="status <?php echo e($s->css()); ?>"><?php echo e($s === OrderStage::Delivered ? 'Delivered this month' : $s->label()); ?></span><span class="ms-auto mono"><?php echo e($pipeline[$s->value]); ?></span>
                                </a>
                                <div class="load"><div class="bar"><span style="width:<?php echo e($pipelineTotal ? min(100, $pipeline[$s->value] / max(1, $pipelineTotal) * 100) : 0); ?>%"></span></div></div>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </section>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5 reveal d3">
            <section class="panel h-100">
                <div class="panel-head">
                    <h2>Craftsman workload</h2><span class="live" id="workloadStamp">live</span>
                    <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('production.allocate')): ?><div class="tail"><a href="<?php echo e(route('schedule.index')); ?>" class="small">Schedule</a></div><?php endif; ?>
                </div>
                <div class="panel-body pt-2" id="workload" data-endpoint="<?php echo e(route('ajax.workload')); ?>">
                    <?php for($i = 0; $i < 4; $i++): ?><div class="py-2"><div class="skel w-50 mb-2"></div><div class="skel"></div></div><?php endfor; ?>
                </div>
                <div class="panel-foot text-muted small-2">Hours logged plus planned this week against each bench. The rule marks the <?php echo e(config('apex.planning_limit') * 100); ?>% planning limit. Refreshes every 30 seconds.</div>
            </section>
        </div>
        <div class="col-xl-7 reveal d3">
            <section class="panel h-100">
                <div class="panel-head"><h2>Due in the next 7 days</h2><span class="meta"><?php echo e($dueSoon->count()); ?> orders</span>
                    <div class="tail"><a href="<?php echo e(route('orders.index', ['due' => 'week'])); ?>" class="small">All orders</a></div></div>
                <?php if($dueSoon->isEmpty()): ?>
                    <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'bench','title' => 'Nothing due this week']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'bench','title' => 'Nothing due this week']); ?>The next seven days are clear. A good moment to get ahead on drawings. <?php echo $__env->renderComponent(); ?>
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
                        <thead><tr><th>Order</th><th>Client</th><th>Stage</th><th class="t-right">Due</th></tr></thead>
                        <tbody>
                        <?php $__currentLoopData = $dueSoon; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td><a class="row-link mono" href="<?php echo e(route('orders.show', $o)); ?>"><?php echo e($o->number); ?></a><div class="text-muted small-2"><?php echo e($o->title); ?></div></td>
                                <td><?php echo e($o->client->name); ?></td>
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
                                <td class="t-right num <?php echo e($o->isLate() || ($o->due_date->lte(now()->addDays(3)) && $o->stage->position() < OrderStage::QualityCheck->position()) ? 'text-danger' : ''); ?>"><?php echo e($o->due_date->format('D j M')); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/dashboard.blade.php ENDPATH**/ ?>