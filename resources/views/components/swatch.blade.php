@props(['name', 'size' => null])
<span {{ $attributes->merge(['class' => 'swatch sw-'.\App\Support\Craft::swatch($name).($size ? ' '.$size : '')]) }} title="{{ $name }}" aria-hidden="true"></span>
