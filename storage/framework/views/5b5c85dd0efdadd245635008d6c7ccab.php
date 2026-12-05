<tr data-row>
    <td>
        <select class="form-select form-select-sm" name="items[<?php echo e($i); ?>][product_id]" data-product aria-label="Product">
            <option value="">Custom item…</option>
            <?php $__currentLoopData = $products->groupBy('category.name'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat => $group): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <optgroup label="<?php echo e($cat); ?>">
                    <?php $__currentLoopData = $group; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($p->id); ?>" <?php if(($item['product_id'] ?? null) == $p->id): echo 'selected'; endif; ?>><?php echo e($p->name); ?> · <?php echo e($p->code); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </optgroup>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </select>
        <input class="form-control form-control-sm mt-1 <?php echo e(($item['product_id'] ?? null) ? 'd-none' : ''); ?>" name="items[<?php echo e($i); ?>][description]" value="<?php echo e(($item['product_id'] ?? null) ? '' : ($item['description'] ?? '')); ?>" placeholder="Describe the custom item" data-desc>
        <div class="text-muted small-2 mt-1" data-hint></div>
    </td>
    <td><input class="form-control form-control-sm text-end num" name="items[<?php echo e($i); ?>][qty]" value="<?php echo e($item['qty'] ?? 1); ?>" inputmode="numeric" data-qty aria-label="Quantity"></td>
    <td><input class="form-control form-control-sm text-end num" name="items[<?php echo e($i); ?>][unit_price]" value="<?php echo e($item['unit_price'] ?? ''); ?>" inputmode="numeric" data-price aria-label="Unit price"></td>
    <td><input class="form-control form-control-sm text-end num" name="items[<?php echo e($i); ?>][bench_hours]" value="<?php echo e($item['bench_hours'] ?? ''); ?>" inputmode="decimal" data-hours aria-label="Bench hours each" placeholder="—"></td>
    <td class="t-right num" data-total>—</td>
    <td class="t-right"><button type="button" class="btn btn-ghost btn-sm" data-remove aria-label="Remove item"><i class="fa-solid fa-xmark"></i></button></td>
</tr>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/orders/partials/item-row.blade.php ENDPATH**/ ?>