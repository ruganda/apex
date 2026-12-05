<!doctype html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?php echo e(config('apex.company.name')); ?> designs, builds and installs bespoke furniture and commercial interiors in Kampala — every order tracked from drawing to delivery.">
    <title><?php echo e(config('apex.company.short')); ?> · Custom Furniture &amp; Commercial Interiors</title>
    <?php echo $__env->make('partials.theme-head', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
</head>
<body class="mkt">

<header class="mkt-nav">
    <div class="mkt-wrap mkt-nav-inner">
        <a href="<?php echo e(url('/')); ?>" class="brand">
            <span class="brand-mark">A</span>
            <span class="brand-name"><?php echo e(config('apex.company.short')); ?><small>Custom Furniture &amp; Commercial Interiors</small></span>
        </a>
        <nav class="mkt-links d-none d-md-flex">
            <a href="#build">What we build</a>
            <a href="#process">Our process</a>
            <a href="#work">Our work</a>
            <a href="#contact">Contact</a>
        </nav>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="icon-btn theme-toggle" data-theme-toggle aria-label="Switch theme"><i class="fa-solid fa-sun"></i><i class="fa-solid fa-moon"></i></button>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-line mkt-nav-login">Client &amp; staff login</a>
        </div>
    </div>
</header>

<section class="mkt-hero">
    <img src="<?php echo e(asset('images/home/hero-craftsman.jpg')); ?>" alt="Craftsman squaring a cut on the bench saw in the Apex workshop" class="mkt-hero-img">
    <div class="mkt-hero-scrim"></div>
    <div class="mkt-wrap mkt-hero-inner">
        <span class="eyebrow mkt-eyebrow">Custom furniture &amp; commercial interiors · Kampala</span>
        <h1 class="mkt-h1">Furniture built on the <em>bench</em>, not off a shelf.</h1>
        <p class="mkt-lede">We design, build and install bespoke furniture and commercial interiors for homes, offices and boardrooms — every drawing, material and bench hour tracked from first sketch to final delivery.</p>
        <div class="mkt-hero-actions">
            <a href="#contact" class="btn btn-ink">Start a project</a>
            <a href="<?php echo e(route('login')); ?>" class="btn btn-line mkt-on-dark">Client &amp; staff login</a>
        </div>
    </div>
</section>

<section class="mkt-section" id="build">
    <div class="mkt-wrap">
        <div class="mkt-section-head">
            <span class="eyebrow">What we build</span>
            <h2>One workshop, four kinds of work</h2>
            <p class="text-muted mkt-section-sub">Every piece starts as a drawing, not a catalogue page — sized to the room and the job, not the other way around.</p>
        </div>
        <div class="mkt-grid">
            <article class="mkt-tile">
                <img src="<?php echo e(asset('images/home/cat-seating.jpg')); ?>" alt="Tan leather sofa, upholstered in the Apex workshop">
                <?php if (isset($component)) { $__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.glyph','data' => ['kind' => 'chair','class' => 'mkt-tile-glyph']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('glyph'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['kind' => 'chair','class' => 'mkt-tile-glyph']); ?>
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
                <div class="mkt-tile-body"><h3>Lounge &amp; seating</h3><p>Sofas, chairs and banquettes for homes, lobbies and reception areas.</p></div>
            </article>
            <article class="mkt-tile">
                <img src="<?php echo e(asset('images/home/cat-tables.jpg')); ?>" alt="Dining table built to size with matching chairs">
                <?php if (isset($component)) { $__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.glyph','data' => ['kind' => 'table','class' => 'mkt-tile-glyph']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('glyph'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['kind' => 'table','class' => 'mkt-tile-glyph']); ?>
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
                <div class="mkt-tile-body"><h3>Tables &amp; boardrooms</h3><p>Dining, conference and meeting tables, built to the exact room.</p></div>
            </article>
            <article class="mkt-tile">
                <img src="<?php echo e(asset('images/home/cat-casegoods.jpg')); ?>" alt="Solid timber headboard showing the natural wood grain">
                <?php if (isset($component)) { $__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.glyph','data' => ['kind' => 'shelf','class' => 'mkt-tile-glyph']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('glyph'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['kind' => 'shelf','class' => 'mkt-tile-glyph']); ?>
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
                <div class="mkt-tile-body"><h3>Case goods &amp; joinery</h3><p>Wardrobes, headboards, cabinetry and fitted built-ins.</p></div>
            </article>
            <article class="mkt-tile">
                <img src="<?php echo e(asset('images/home/cat-stools.jpg')); ?>" alt="Whitewashed solid wood stool, studio shot">
                <?php if (isset($component)) { $__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.glyph','data' => ['kind' => 'stool','class' => 'mkt-tile-glyph']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('glyph'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['kind' => 'stool','class' => 'mkt-tile-glyph']); ?>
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
                <div class="mkt-tile-body"><h3>Stools &amp; occasional</h3><p>Stools, side tables and small-batch pieces, made to match.</p></div>
            </article>
        </div>
    </div>
</section>

<section class="mkt-section mkt-section-alt" id="process">
    <div class="mkt-wrap">
        <div class="mkt-section-head">
            <span class="eyebrow">Our process</span>
            <h2>From drawing to delivery, kept in one place</h2>
        </div>
        <div class="mkt-process">
            <div class="mkt-step">
                <?php if (isset($component)) { $__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.glyph','data' => ['kind' => 'table']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('glyph'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['kind' => 'table']); ?>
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
                <h3>1 · Design</h3>
                <p>We draw every piece to scale and agree the revision before a single board is cut.</p>
            </div>
            <div class="mkt-step">
                <div class="mkt-step-swatches">
                    <?php if (isset($component)) { $__componentOriginal332ce3100d9092302ca0878dcd849433 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal332ce3100d9092302ca0878dcd849433 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.swatch','data' => ['name' => 'Walnut']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('swatch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'Walnut']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $attributes = $__attributesOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__attributesOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $component = $__componentOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__componentOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal332ce3100d9092302ca0878dcd849433 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal332ce3100d9092302ca0878dcd849433 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.swatch','data' => ['name' => 'Oak']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('swatch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'Oak']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $attributes = $__attributesOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__attributesOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $component = $__componentOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__componentOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
                    <?php if (isset($component)) { $__componentOriginal332ce3100d9092302ca0878dcd849433 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal332ce3100d9092302ca0878dcd849433 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.swatch','data' => ['name' => 'Leather']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('swatch'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['name' => 'Leather']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $attributes = $__attributesOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__attributesOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal332ce3100d9092302ca0878dcd849433)): ?>
<?php $component = $__componentOriginal332ce3100d9092302ca0878dcd849433; ?>
<?php unset($__componentOriginal332ce3100d9092302ca0878dcd849433); ?>
<?php endif; ?>
                </div>
                <h3>2 · Source materials</h3>
                <p>Stock is reserved against your order, so nothing short-ships the build mid-way.</p>
            </div>
            <div class="mkt-step">
                <?php if (isset($component)) { $__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.glyph','data' => ['kind' => 'chair']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('glyph'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['kind' => 'chair']); ?>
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
                <h3>3 · Craft</h3>
                <p>Built on the bench by our own craftsmen, logged hour by hour against the job.</p>
            </div>
            <div class="mkt-step">
                <?php if (isset($component)) { $__componentOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf639baac6e1f7fbe41faf38a5ea1892 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.glyph','data' => ['kind' => 'crate']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('glyph'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['kind' => 'crate']); ?>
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
                <h3>4 · Deliver &amp; install</h3>
                <p>Delivered and installed on schedule, signed off on site before we call it done.</p>
            </div>
        </div>
    </div>
</section>

<section class="mkt-section" id="work">
    <div class="mkt-wrap">
        <div class="mkt-section-head">
            <span class="eyebrow">Our work</span>
            <h2>Spaces we've furnished</h2>
        </div>
        <div class="mkt-gallery">
            <figure><img src="<?php echo e(asset('images/home/space-office.jpg')); ?>" alt="Furnished office lounge with upholstered seating"><figcaption>Office reception &amp; lounge</figcaption></figure>
            <figure><img src="<?php echo e(asset('images/home/space-lounge.jpg')); ?>" alt="Upholstered chair in a residential living room"><figcaption>Residential living room</figcaption></figure>
            <figure><img src="<?php echo e(asset('images/home/space-minimal.jpg')); ?>" alt="Minimal dining nook with a round table and chair"><figcaption>Private dining nook</figcaption></figure>
        </div>
    </div>
</section>

<section class="mkt-quote-band">
    <div class="mkt-wrap mkt-quote">
        <p>&ldquo;Apex redid our boardroom and reception inside six weeks — on budget, and exactly to the drawing we signed off.&rdquo;</p>
        <div class="mkt-quote-attr"><span class="avatar" style="--h:150">FM</span><div><b>Facilities Manager</b><small class="text-muted d-block">Commercial fit-out client, Kampala</small></div></div>
    </div>
</section>

<section class="mkt-cta" id="contact">
    <div class="mkt-wrap mkt-cta-inner">
        <div>
            <h2>Have a drawing, a floor plan, or just an idea?</h2>
            <p>Tell us what the room needs to do, and we'll come back with a drawing and a price.</p>
        </div>
        <div class="mkt-cta-actions">
            <a href="mailto:<?php echo e(config('apex.company.email')); ?>" class="btn btn-ink"><i class="fa-solid fa-envelope me-2"></i><?php echo e(config('apex.company.email')); ?></a>
            <a href="tel:<?php echo e(config('apex.company.phone')); ?>" class="btn btn-line mkt-on-dark"><i class="fa-solid fa-phone me-2"></i><?php echo e(config('apex.company.phone')); ?></a>
        </div>
    </div>
</section>

<footer class="mkt-footer">
    <div class="mkt-wrap mkt-footer-grid">
        <div class="mkt-footer-brand">
            <span class="brand"><span class="brand-mark">A</span><span class="brand-name"><?php echo e(config('apex.company.short')); ?></span></span>
            <p class="text-muted"><?php echo e(config('apex.company.name')); ?></p>
            <?php $__currentLoopData = config('apex.company.address'); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <p class="text-muted mb-0"><?php echo e($line); ?></p>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <div>
            <h4>Company</h4>
            <a href="#build">What we build</a>
            <a href="#process">Our process</a>
            <a href="#work">Our work</a>
        </div>
        <div>
            <h4>Get in touch</h4>
            <a href="mailto:<?php echo e(config('apex.company.email')); ?>"><?php echo e(config('apex.company.email')); ?></a>
            <a href="tel:<?php echo e(config('apex.company.phone')); ?>"><?php echo e(config('apex.company.phone')); ?></a>
        </div>
        <div>
            <h4>Already a client?</h4>
            <a href="<?php echo e(route('login')); ?>">Client &amp; staff login</a>
        </div>
    </div>
    <div class="mkt-wrap mkt-footer-bottom">
        <span>&copy; <?php echo e(now()->year); ?> <?php echo e(config('apex.company.name')); ?></span>
        <span class="text-muted">TIN <?php echo e(config('apex.company.tin')); ?></span>
    </div>
</footer>

</body>
</html>
<?php /**PATH /Users/mac/Desktop/apex/resources/views/home.blade.php ENDPATH**/ ?>