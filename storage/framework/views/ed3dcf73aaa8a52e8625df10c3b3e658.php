<?php if (isset($component)) { $__componentOriginal9ac128a9029c0e4701924bd2d73d7f54 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal9ac128a9029c0e4701924bd2d73d7f54 = $attributes; } ?>
<?php $component = App\View\Components\AppLayout::resolve(['title' => 'People & roles','crumbs' => ['Directory', 'People & roles']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('app-layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\AppLayout::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
    <?php if (isset($component)) { $__componentOriginal00a2e3c817942d1565d2933416f28c6a = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal00a2e3c817942d1565d2933416f28c6a = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.page-head','data' => ['title' => 'People & roles','lead' => 'Staff accounts and what each role can do. Client logins are managed from each client\'s page.']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('page-head'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => 'People & roles','lead' => 'Staff accounts and what each role can do. Client logins are managed from each client\'s page.']); ?>
         <?php $__env->slot('actions', null, []); ?> <a href="<?php echo e(route('people.create')); ?>" class="btn btn-primary"><i class="fa-solid fa-user-plus me-2"></i>Invite person</a> <?php $__env->endSlot(); ?>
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
    <nav class="tabs reveal d1"><a href="<?php echo e(route('people.index')); ?>" class="active">People <span class="n"><?php echo e($counts->sum()); ?></span></a><a href="<?php echo e(route('people.roles')); ?>">Role permissions</a></nav>
    <section class="panel reveal d2">
        <form class="filterbar" method="get" data-autosubmit>
            <?php if(request('role')): ?><input type="hidden" name="role" value="<?php echo e(request('role')); ?>"><?php endif; ?>
            <div class="search"><i class="fa-solid fa-magnifying-glass"></i><input class="form-control" name="q" value="<?php echo e(request('q')); ?>" placeholder="Name or email" aria-label="Search people"></div>
            <a class="chip <?php echo e($role ? '' : 'on'); ?>" href="<?php echo e(route('people.index', ['q' => request('q')])); ?>">All <span class="n"><?php echo e($counts->sum()); ?></span></a>
            <?php $__currentLoopData = App\Enums\Role::staff(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="chip <?php echo e($role === $r ? 'on' : ''); ?>" href="<?php echo e(route('people.index', ['role' => $r->value, 'q' => request('q')])); ?>"><?php echo e(\Illuminate\Support\Str::plural($r->label())); ?> <span class="n"><?php echo e($counts[$r->value]); ?></span></a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </form>
        <div class="table-responsive">
        <table class="table table-hover">
            <thead><tr><th>Name</th><th>Role</th><th>Bench / team</th><th class="t-right">Open jobs</th><th>Last active</th><th></th></tr></thead>
            <tbody>
            <?php $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr class="<?php echo e($p->is_active ? '' : 'text-muted'); ?>">
                    <td><div class="d-flex align-items-center gap-2"><span class="avatar" <?php if (! ($p->is_active)): ?> style="opacity:.5" <?php endif; ?>><?php echo e($p->initials()); ?></span><div><div class="fw-medium"><?php echo e($p->name); ?></div><div class="text-muted small-2"><?php echo e($p->email); ?></div></div></div></td>
                    <td><span class="tag <?php echo e($p->role() === App\Enums\Role::Admin ? 'solid' : ''); ?>"><?php echo e($p->role()?->label() ?? 'No role'); ?></span> <?php if (! ($p->is_active)): ?><span class="tag">deactivated</span><?php endif; ?></td>
                    <td><?php echo e($p->team ?? '—'); ?></td>
                    <td class="t-right num"><?php echo e(($p->booked_open + $p->craft_open + $p->design_open) ?: '—'); ?></td>
                    <td class="text-muted small"><?php echo e($p->last_seen_at?->diffForHumans() ?? 'Never'); ?></td>
                    <td class="t-right">
                        <div class="d-inline-flex gap-1">
                        <a href="<?php echo e(route('people.edit', $p)); ?>" class="btn btn-ghost btn-sm" aria-label="Edit <?php echo e($p->name); ?>"><i class="fa-regular fa-pen-to-square"></i></a>
                        <?php if (app(\Illuminate\Contracts\Auth\Access\Gate::class)->check('changeRoleOrStatus', $p)): ?>
                            <form method="post" action="<?php echo e(route('people.status', $p)); ?>" onsubmit="return confirm('<?php echo e($p->is_active ? 'Deactivate' : 'Reactivate'); ?> <?php echo e($p->name); ?>?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <button class="btn btn-ghost btn-sm" aria-label="<?php echo e($p->is_active ? 'Deactivate' : 'Reactivate'); ?> <?php echo e($p->name); ?>" title="<?php echo e($p->is_active ? 'Deactivate' : 'Reactivate'); ?>">
                                    <i class="fa-solid <?php echo e($p->is_active ? 'fa-user-slash' : 'fa-user-check'); ?>"></i>
                                </button>
                            </form>
                        <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
        </div>
        <?php if (isset($component)) { $__componentOriginal1667981b6c071c5a4f4cc9ecb2627444 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1667981b6c071c5a4f4cc9ecb2627444 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.pager','data' => ['paginator' => $users,'noun' => 'people']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('pager'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['paginator' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($users),'noun' => 'people']); ?>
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
<?php /**PATH /Users/mac/Desktop/apex/resources/views/people/index.blade.php ENDPATH**/ ?>