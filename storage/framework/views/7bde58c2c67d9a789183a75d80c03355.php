<?php use App\Support\Money; ?>
<!doctype html><html><head><meta charset="utf-8"><?php echo $__env->make('pdf._style', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></head><body>
<span class="mark">A</span><span class="brand"><?php echo e(config('apex.company.name')); ?></span>
<h1 style="margin-top:16px"><?php echo e($report::title()); ?></h1>
<div class="muted"><?php echo e($report->subtitle()); ?> · prepared for <?php echo e(auth()->user()->name); ?></div>
<div class="rule"></div>
<table class="kpi" style="margin-bottom:16px"><tr><?php $__currentLoopData = $report->summary(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td><div class="eyebrow"><?php echo e($s['label']); ?></div><div class="v"><?php echo e($s['value']); ?></div></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></table>
<table>
    <thead><tr><?php $__currentLoopData = $report->columns(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th class="<?php echo e(($c['align'] ?? '') === 'end' ? 'r' : ''); ?>"><?php echo e($c['label']); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr></thead>
    <tbody>
    <?php $__empty_1 = true; $__currentLoopData = $rows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <tr><?php $__currentLoopData = $report->columns(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><td class="<?php echo e(($c['align'] ?? '') === 'end' ? 'r' : ''); ?> <?php echo e($row[$i] === 'LATE' ? 'late' : ''); ?>"><?php echo e(($c['money'] ?? false) ? Money::format($row[$i]) : $row[$i]); ?></td><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tr>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <tr><td colspan="<?php echo e(count($report->columns())); ?>" class="muted">No data for this period.</td></tr>
    <?php endif; ?>
    </tbody>
</table>
<div class="foot">Generated <?php echo e(now()->format('j M Y H:i')); ?> · <?php echo e(count($rows)); ?> rows</div>
</body></html>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/pdf/report.blade.php ENDPATH**/ ?>