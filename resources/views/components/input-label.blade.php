@props(['value'])

<label {{ $attributes->merge(['class' => 'form-label fw-bold small']) }}>
    {{ $value ?? $slot }}
</label>
