<?php
    use App\Support\Money;
    $editing = $order->exists;
    $productJson = $products->map(fn ($p) => ['id' => $p->id, 'name' => $p->name, 'code' => $p->code, 'price' => $p->base_price, 'hours' => $p->bench_hours, 'description' => $p->description, 'category' => $p->category->name])->values();
    $selectedClient = $clients->firstWhere('id', old('client_id', $order->client_id));
?>
<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => $editing ? 'Edit '.$order->number : 'New order','crumbs' => [['Orders', route('orders.index')], $editing ? $order->number : 'New order']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <form method="post" action="<?php echo e($editing ? route('orders.update', $order) : route('orders.store')); ?>" id="orderForm"
          data-feasibility="<?php echo e(route('ajax.feasibility')); ?>" data-clients="<?php echo e(route('ajax.clients')); ?>" data-order="<?php echo e($order->number); ?>">
        <?php echo csrf_field(); ?> <?php if($editing): ?> <?php echo method_field('put'); ?> <?php endif; ?>
        <script type="application/json" id="productData"><?php echo json_encode($productJson, 15, 512) ?></script>

        <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => $editing ? 'Edit '.$order->number : 'New order','lead' => 'Materials and bench capacity are checked as you fill this in. Orders that exceed capacity need operations sign-off.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($editing ? 'Edit '.$order->number : 'New order'),'lead' => 'Materials and bench capacity are checked as you fill this in. Orders that exceed capacity need operations sign-off.']); ?>
             <?php $__env->slot('actions', null, []); ?> 
                <a href="<?php echo e($editing ? route('orders.show', $order) : route('orders.index')); ?>" class="btn btn-ghost">Cancel</a>
                <button class="btn btn-primary"><?php echo e($editing ? 'Save changes' : 'Create order'); ?></button>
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

        <div class="row g-5">
            <div class="col-xl-8 reveal d1">
                <div class="field-section">
                    <div class="about"><h3>Client</h3><p>Start typing to find a client. New clients are added under Clients.</p></div>
                    <div>
                        <div class="position-relative mb-3">
                            <label class="form-label" for="clientSearch">Client</label>
                            <input class="form-control <?php $__errorArgs = ['client_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="clientSearch" value="<?php echo e($selectedClient?->name); ?>" autocomplete="off" placeholder="Search clients" role="combobox" aria-expanded="false" aria-controls="clientSuggest">
                            <input type="hidden" name="client_id" id="clientId" value="<?php echo e(old('client_id', $order->client_id)); ?>">
                            <div class="suggest" id="clientSuggest" role="listbox"></div>
                            <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('client_id')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('client_id'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                            <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('clients.manage')): ?><div class="form-text">Not listed? <a href="<?php echo e(route('clients.create')); ?>" target="_blank">Add a client</a> in a new tab.</div><?php endif; ?>
                        </div>
                        <div class="row g-3">
                            <div class="col-md-8"><label class="form-label" for="title">Order title</label>
                                <input class="form-control <?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="title" name="title" value="<?php echo e(old('title', $order->title)); ?>" placeholder="e.g. Executive boardroom set" required>
                                <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('title')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('title'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?></div>
                            <div class="col-md-4"><label class="form-label" for="client_po">Client PO number</label>
                                <input class="form-control" id="client_po" name="client_po" value="<?php echo e(old('client_po', $order->client_po)); ?>" placeholder="Optional"></div>
                        </div>
                    </div>
                </div>

                <div class="field-section wide">
                    <div class="about"><h3>Items</h3><p>Prices and bench hours come from the product line. Leave product empty for a custom item.</p></div>
                    <div>
                        <section class="panel">
                            <div class="table-responsive">
                            <table class="table" id="lineItems" style="table-layout:fixed;min-width:600px">
                                <thead><tr><th>Item</th><th class="t-right" style="width:84px">Qty</th><th class="t-right" style="width:130px">Unit, UGX</th><th class="t-right" style="width:84px">Bench h</th><th class="t-right" style="width:120px">Line total</th><th style="width:44px"></th></tr></thead>
                                <tbody>
                                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php echo $__env->make('orders.partials.item-row', ['i' => $i, 'item' => $item], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                            </div>
                            <template id="itemRowTpl"><?php echo $__env->make('orders.partials.item-row', ['i' => '__I__', 'item' => []], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></template>
                            <div class="panel-foot d-flex">
                                <button type="button" class="btn btn-ghost btn-sm" id="addItem"><i class="fa-solid fa-plus me-2"></i>Add item</button>
                                <span class="ms-auto text-muted">Subtotal <span class="num text-body fw-semibold ms-2" id="subtotal">—</span>
                                    <span class="ms-3">incl. VAT <span class="num text-body ms-2" id="grandTotal">—</span></span></span>
                            </div>
                        </section>
                        <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('items')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('items'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
                    </div>
                </div>

                <div class="field-section">
                    <div class="about"><h3>Delivery</h3><p>The requested date is tested against bench availability.</p></div>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="dueDate">Requested delivery</label>
                            <input type="date" class="form-control <?php $__errorArgs = ['due_date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" id="dueDate" name="due_date" value="<?php echo e(old('due_date', $order->due_date?->toDateString())); ?>" required>
                            <?php if (isset($component)) { $__componentOriginalf94ed9c5393ef72725d159fe01139746 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf94ed9c5393ef72725d159fe01139746 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.input-error','data' => ['messages' => $errors->get('due_date')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('input-error'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['messages' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($errors->get('due_date'))]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $attributes = $__attributesOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__attributesOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf94ed9c5393ef72725d159fe01139746)): ?>
<?php $component = $__componentOriginalf94ed9c5393ef72725d159fe01139746; ?>
<?php unset($__componentOriginalf94ed9c5393ef72725d159fe01139746); ?>
<?php endif; ?></div>
                        <div class="col-md-6"><label class="form-label" for="site">Site</label>
                            <input class="form-control" id="site" name="site_address" value="<?php echo e(old('site_address', $order->site_address)); ?>"></div>
                        <div class="col-12"><label class="form-label" for="spec">Specification notes</label>
                            <textarea class="form-control" id="spec" name="specification" rows="4" placeholder="Room dimensions, finishes, access restrictions…"><?php echo e(old('specification', $order->specification)); ?></textarea></div>
                    </div>
                </div>

                <div class="field-section">
                    <div class="about"><h3>Payment terms</h3><p>Accounts raise the invoice from the order once it is booked.</p></div>
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label" for="dep">Deposit</label>
                            <div class="input-group"><input class="form-control text-end num" id="dep" name="deposit_percent" value="<?php echo e(old('deposit_percent', $order->deposit_percent)); ?>" inputmode="numeric"><span class="input-group-text">%</span></div></div>
                        <div class="col-md-4"><label class="form-label" for="terms">Balance due</label>
                            <select class="form-select" id="terms" name="balance_terms">
                                <?php $__currentLoopData = ['On delivery', 'Net 30 after delivery', 'Net 60 after delivery']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option <?php if(old('balance_terms', $order->balance_terms) === $t): echo 'selected'; endif; ?>><?php echo e($t); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select></div>
                        <?php if($canPickAgent): ?>
                        <div class="col-md-4"><label class="form-label" for="agent">Sales agent</label>
                            <select class="form-select" id="agent" name="sales_agent_id">
                                <option value="">Me (<?php echo e(auth()->user()->name); ?>)</option>
                                <?php $__currentLoopData = $agents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option value="<?php echo e($a->id); ?>" <?php if(old('sales_agent_id', $order->sales_agent_id) == $a->id): echo 'selected'; endif; ?>><?php echo e($a->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select></div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <aside class="col-xl-4 reveal d2">
                <div class="position-sticky" style="top:80px">
                    <section class="panel" id="feasibility" aria-live="polite">
                        <div class="panel-head"><h3>Can we take this order?</h3><span class="live ms-auto" id="feasStamp">waiting</span></div>
                        <div class="panel-body pb-2">
                            <div class="eyebrow mb-1">Materials</div>
                            <div id="matRows"><div class="text-muted small py-2">Add items to see material needs.</div></div>
                            <div class="eyebrow mt-3 mb-2">Bench capacity</div>
                            <div id="capBox" class="small text-muted">Pick a delivery date.</div>
                            <div class="callout mt-3 mb-3" id="verdict" style="display:none"></div>
                        </div>
                        <div class="panel-foot d-flex align-items-center">
                            <span class="text-muted">Earliest safe date</span><a href="#" class="num ms-auto fw-semibold" id="earliest" data-date="">—</a>
                        </div>
                    </section>
                    <?php if($canOverride && ! $editing): ?>
                        <div class="form-check mt-3">
                            <input class="form-check-input" type="checkbox" name="override_capacity" value="1" id="override" <?php if(old('override_capacity')): echo 'checked'; endif; ?>>
                            <label class="form-check-label small" for="override">Book even if over capacity (operations override, logged)</label>
                        </div>
                    <?php endif; ?>
                </div>
            </aside>
        </div>
    </form>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/orders/form.blade.php ENDPATH**/ ?>