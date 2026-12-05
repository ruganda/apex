
<div class="offcanvas offcanvas-end" tabindex="-1" id="pay" aria-labelledby="payTitle">
    <div class="offcanvas-header"><div class="offcanvas-title" id="payTitle">Record payment</div><button type="button" class="btn-close" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
    <div class="offcanvas-body">
        <form method="post" enctype="multipart/form-data" id="payForm" action="<?php echo e($selected ? route('payments.store', $selected) : '#'); ?>">
            <?php echo csrf_field(); ?>
            <label class="form-label" for="payInvoice">Invoice</label>
            <select class="form-select mb-2" id="payInvoice" required>
                <?php if (! ($selected)): ?><option value="">Choose an invoice…</option><?php endif; ?>
                <?php $__currentLoopData = $invoices; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $inv): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e(route('payments.store', $inv)); ?>" data-balance="<?php echo e($inv->balance()); ?>" data-total="<?php echo e($inv->total); ?>" data-count="<?php echo e($inv->payments_count ?? $inv->payments->count()); ?>" <?php if($selected?->is($inv)): echo 'selected'; endif; ?>><?php echo e($inv->number); ?> · <?php echo e($inv->client->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
            <div class="callout ok mb-4 small" id="payBalance" <?php if (! ($selected)): ?> style="display:none" <?php endif; ?>>
                <?php if($selected): ?> Balance <span class="num fw-semibold"><?php echo e(\App\Support\Money::format($selected->balance())); ?></span> of <?php echo e(\App\Support\Money::format($selected->total)); ?> <?php endif; ?>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-7"><label class="form-label" for="payAmount">Amount, UGX</label><input class="form-control num text-end" id="payAmount" name="amount" value="<?php echo e(old('amount', $selected?->balance())); ?>" inputmode="numeric" required></div>
                <div class="col-5"><label class="form-label" for="payDate">Date</label><input type="date" class="form-control" id="payDate" name="paid_at" value="<?php echo e(old('paid_at', today()->toDateString())); ?>" max="<?php echo e(today()->toDateString()); ?>" required></div>
            </div>
            <label class="form-label">Method</label>
            <div class="segmented mb-3 w-100 d-flex" role="radiogroup">
                <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <input type="radio" class="btn-check" name="method" id="m-<?php echo e($m->value); ?>" value="<?php echo e($m->value); ?>" <?php if(old('method', 'bank_transfer') === $m->value): echo 'checked'; endif; ?>>
                    <label class="btn flex-fill" for="m-<?php echo e($m->value); ?>"><?php echo e($m->label()); ?></label>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            <label class="form-label" for="payRef">Reference</label>
            <input class="form-control mb-3" id="payRef" name="reference" value="<?php echo e(old('reference')); ?>" placeholder="Bank ref, cheque or mobile money transaction ID">
            <label class="form-label" for="payProof">Proof of payment</label>
            <input type="file" class="form-control mb-3" id="payProof" name="proof" accept=".pdf,.png,.jpg,.jpeg">
            <label class="form-label" for="payNotes">Notes</label>
            <input class="form-control mb-4" id="payNotes" name="notes" value="<?php echo e(old('notes')); ?>">
            <button class="btn btn-primary w-100">Record and issue receipt</button>
        </form>
    </div>
</div>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/invoices/partials/pay-form.blade.php ENDPATH**/ ?>