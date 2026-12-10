@props(['height' => 40])

{{-- Alpha Health Group shield. Sized by height only so the aspect ratio is kept. --}}
<img src="{{ asset('images/brand/alpha-shield.png') }}" alt="Alpha Health Group"
    {{ $attributes->merge(['style' => 'height: '.(int) $height.'px; width: auto;']) }}>
