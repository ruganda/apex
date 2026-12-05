{{-- Accent color menu; the choice is kept per browser (see app.js). --}}
<div class="dropdown">
    <button type="button" class="icon-btn accent-btn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Accent color" title="Accent color"><i class="fa-solid fa-palette"></i></button>
    <ul class="dropdown-menu dropdown-menu-end accent-menu">
        <li><span class="dropdown-header eyebrow px-2">Accent color</span></li>
        @foreach (['green' => 'Workshop green', 'walnut' => 'Walnut', 'brass' => 'Brass'] as $key => $label)
            <li><button type="button" class="dropdown-item" data-accent-set="{{ $key }}"><span class="accent-dot {{ $key }}"></span>{{ $label }}<i class="fa-solid fa-check"></i></button></li>
        @endforeach
    </ul>
</div>
