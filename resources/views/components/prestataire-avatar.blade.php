@props(['prestataire', 'size' => 'thumb'])

@php
    $imgClass = $size === 'large' ? 'avatar-large' : 'avatar-thumb';
    $placeholderClass = $size === 'large' ? 'avatar-large-placeholder' : 'avatar-thumb-placeholder';
@endphp

@if($prestataire->photo_path)
    <img
        src="{{ asset('storage/'.$prestataire->photo_path) }}"
        alt="Photo de {{ $prestataire->prenoms }} {{ $prestataire->nom }}"
        class="{{ $imgClass }}"
    >
@else
    <div class="{{ $placeholderClass }}">
        <i class="bi bi-person-fill"></i>
    </div>
@endif
