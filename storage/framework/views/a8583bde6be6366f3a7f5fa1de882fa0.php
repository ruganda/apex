<?php use App\Support\Money; $c = config('apex.company'); ?>
<!doctype html><html><head><meta charset="utf-8"><?php echo $__env->make('pdf._style', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></head><body>
<table><tr>
    <td style="border:0;padding:0"><span class="mark">A</span><span class="brand">Apex Custom Furniture<small>&amp; Commercial Interiors Ltd</small></span>
        <h1 style="margin-top:18px">Invoice</h1><div class="mono muted"><?php echo e($invoice->number); ?></div></td>
    <td style="border:0;padding:0" class="r muted"><?php echo implode('<br>', array_map('e', $c['address'])); ?><br>TIN <?php echo e($c['tin']); ?><br><?php echo e($c['email']); ?> · <?php echo e($c['phone']); ?></td>
</tr></table>
<div class="rule"></div>
<table><tr>
    <td style="border:0;padding:0;width:50%"><div class="eyebrow">Billed to</div><b><?php echo e($invoice->client->name); ?></b><br><?php if($invoice->client->contact_name): ?>Attn. <?php echo e($invoice->client->contact_name); ?><br><?php endif; ?><?php echo e($invoice->client->address); ?><?php if($invoice->client->tin): ?><br>TIN <?php echo e($invoice->client->tin); ?><?php endif; ?></td>
    <td style="border:0;padding:0">
        <table>
            <tr><td class="muted" style="border:0;padding:1px 0">Order</td><td class="r mono" style="border:0;padding:1px 0"><?php echo e($invoice->order->number); ?></td></tr>
            <?php if($invoice->order->client_po): ?><tr><td class="muted" style="border:0;padding:1px 0">Client PO</td><td class="r mono" style="border:0;padding:1px 0"><?php echo e($invoice->order->client_po); ?></td></tr><?php endif; ?>
            <tr><td class="muted" style="border:0;padding:1px 0">Issued</td><td class="r" style="border:0;padding:1px 0"><?php echo e($invoice->issued_at->format('j F Y')); ?></td></tr>
            <tr><td class="muted" style="border:0;padding:1px 0">Balance due</td><td class="r" style="border:0;padding:1px 0"><?php echo e($invoice->due_at->format('j F Y')); ?></td></tr>
            <tr><td class="muted" style="border:0;padding:1px 0">Status</td><td class="r" style="border:0;padding:1px 0"><?php echo e($invoice->status->label()); ?></td></tr>
        </table>
    </td>
</tr></table>
<table style="margin-top:18px">
    <thead><tr><th>Description</th><th class="r">Qty</th><th class="r">Unit, UGX</th><th class="r">Amount, UGX</th></tr></thead>
    <tbody><?php $__currentLoopData = $invoice->order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td><?php echo e($i->description); ?><?php if($i->details): ?><br><span class="muted"><?php echo e($i->details); ?></span><?php endif; ?></td><td class="r"><?php echo e($i->qty); ?></td><td class="r"><?php echo e(Money::format($i->unit_price)); ?></td><td class="r"><?php echo e(Money::format($i->line_total)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?></tbody>
</table>
<table style="margin-top:14px"><tr>
    <td style="border:0;width:50%" class="muted"><div class="eyebrow">Payment</div><?php echo e($c['bank']); ?><br><?php echo e($c['mobile_money']); ?><br>Quote <?php echo e($invoice->number); ?> as reference.<?php if($invoice->notes): ?><br><br><span style="color:#1b1a17"><?php echo e($invoice->notes); ?></span><?php endif; ?></td>
    <td style="border:0;padding:0">
        <table class="totals">
            <tr><td class="muted">Subtotal</td><td class="r"><?php echo e(Money::format($invoice->subtotal)); ?></td></tr>
            <tr><td class="muted">VAT <?php echo e(config('apex.vat_rate') * 100); ?>%</td><td class="r"><?php echo e(Money::format($invoice->vat_amount)); ?></td></tr>
            <tr><td>Total</td><td class="r"><?php echo e(Money::format($invoice->total)); ?></td></tr>
            <?php $__currentLoopData = $invoice->payments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><tr><td class="muted">Paid · <?php echo e($p->receipt_number); ?>, <?php echo e($p->paid_at->format('j M Y')); ?></td><td class="r muted">-<?php echo e(Money::format($p->amount)); ?></td></tr><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <tr class="grand"><td>Balance due, UGX</td><td class="r"><?php echo e(Money::format($invoice->balance())); ?></td></tr>
        </table>
    </td>
</tr></table>
<div class="foot"><?php echo e($c['name']); ?> · Generated <?php echo e(now()->format('j M Y H:i')); ?></div>
</body></html>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/pdf/invoice.blade.php ENDPATH**/ ?>