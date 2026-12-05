<?php use App\Support\Money; $key = $report::key(); $q = request()->only(['from', 'to']); ?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'Reports','crumbs' => ['Finance', 'Reports']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => 'Reports','lead' => 'Pick a summary, set the period, preview it, then export.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'Reports','lead' => 'Pick a summary, set the period, preview it, then export.']); ?>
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
            <nav class="panel rep-list" aria-label="Reports">
                <?php $__currentLoopData = $available; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k => $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e(route('reports.index', array_merge($q, ['report' => $k]))); ?>" class="<?php echo e($k === $key ? 'on' : ''); ?>" <?php if($k === $key): ?> aria-current="page" <?php endif; ?>>
                        <div class="fw-medium"><?php echo e($class::title()); ?></div><div class="d"><?php echo e($class::description()); ?></div>
                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>
        </div>
        <div class="col-xl-9 reveal d2">
            <section class="panel mb-4">
                <div class="panel-body">
                    <?php if($report::dated()): ?>
                    <form class="row g-3 align-items-end" method="get">
                        <input type="hidden" name="report" value="<?php echo e($key); ?>">
                        <div class="col-sm-4"><label class="form-label" for="from">From</label><input type="date" class="form-control" id="from" name="from" value="<?php echo e(request('from', today()->startOfMonth()->toDateString())); ?>"></div>
                        <div class="col-sm-4"><label class="form-label" for="to">To</label><input type="date" class="form-control" id="to" name="to" value="<?php echo e(request('to', today()->toDateString())); ?>"></div>
                        <div class="col-sm-4 d-flex gap-2">
                            <button class="btn btn-line flex-fill">Update preview</button>
                            <div class="dropdown"><button type="button" class="btn btn-ghost" data-bs-toggle="dropdown" aria-label="Presets"><i class="fa-regular fa-calendar"></i></button>
                                <ul class="dropdown-menu dropdown-menu-end">
                                    <?php $__currentLoopData = ['This month' => [today()->startOfMonth(), today()], 'Last month' => [today()->subMonthNoOverflow()->startOfMonth(), today()->subMonthNoOverflow()->endOfMonth()], 'This quarter' => [today()->firstOfQuarter(), today()], 'Year to date' => [today()->startOfYear(), today()]]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => [$a, $b]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><a class="dropdown-item" href="<?php echo e(route('reports.index', ['report' => $key, 'from' => $a->toDateString(), 'to' => $b->toDateString()])); ?>"><?php echo e($label); ?></a></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul></div>
                        </div>
                    </form>
                    <?php else: ?>
                        <p class="text-muted mb-0">This report is a snapshot of the current state, so it has no date range.</p>
                    <?php endif; ?>
                    <div class="mt-4">
                        <span class="form-label d-block">Export</span>
                        <div class="fmt">
                            <a href="<?php echo e(route('reports.export', array_merge($q, ['report' => $key, 'format' => 'pdf']))); ?>"><i class="fa-regular fa-file-pdf"></i><span><span class="d-block fw-medium">PDF</span><span class="small-2 text-muted">For management</span></span></a>
                            <a href="<?php echo e(route('reports.export', array_merge($q, ['report' => $key, 'format' => 'xlsx']))); ?>"><i class="fa-regular fa-file-excel"></i><span><span class="d-block fw-medium">Excel</span><span class="small-2 text-muted">Formatted workbook</span></span></a>
                            <a href="<?php echo e(route('reports.export', array_merge($q, ['report' => $key, 'format' => 'csv']))); ?>"><i class="fa-solid fa-file-csv"></i><span><span class="d-block fw-medium">CSV</span><span class="small-2 text-muted">Raw rows</span></span></a>
                        </div>
                    </div>
                </div>
            </section>

            <section class="panel">
                <div class="panel-head"><h2>Preview · <?php echo e($report::title()); ?></h2><span class="meta"><?php echo e($report->subtitle()); ?></span></div>
                <div class="panel-body border-bottom">
                    <div class="row g-3">
                        <?php $__currentLoopData = $report->summary(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="col-6 col-md"><div class="eyebrow"><?php echo e($s['label']); ?></div><div class="serif" style="font-size:1.75rem"><?php echo e($s['value']); ?></div></div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <?php if(empty($rows)): ?>
                    <?php if (isset($component)) { $__componentOriginal4f22a152e0729cd34293e65bd200d933 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal4f22a152e0729cd34293e65bd200d933 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.empty','data' => ['art' => 'chart','title' => 'No data for this period']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('empty'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['art' => 'chart','title' => 'No data for this period']); ?>Pick a wider date range to see results. <?php echo $__env->renderComponent(); ?>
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
                    <table class="table">
                        <thead><tr><?php $__currentLoopData = $report->columns(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="<?php echo e(($c['align'] ?? '') === 'end' ? 't-right' : ''); ?>"><?php echo e($c['label']); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
                        <tbody>
                        <?php $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr><?php $__currentLoopData = $report->columns(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <td class="<?php echo e(($c['align'] ?? '') === 'end' ? 't-right num' : ''); ?> <?php echo e($row[$i] === 'LATE' ? 'text-danger' : ''); ?>"><?php echo e(($c['money'] ?? false) ? Money::format($row[$i]) : $row[$i]); ?></td>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
                <?php endif; ?>
                <div class="pager"><span>Showing <span class="mono"><?php echo e(count($rows)); ?></span> of <span class="mono"><?php echo e($rowCount); ?></span> rows. Exports include every row.</span></div>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/reports/index.blade.php ENDPATH**/ ?>