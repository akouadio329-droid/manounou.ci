@props(['note' => null, 'count' => null])

@php
    $noteArrondie = $note ? round($note * 2) / 2 : 0;
@endphp

<span class="stars">
    @if($note)
        @for($i = 1; $i <= 5; $i++)
            @if($noteArrondie >= $i)
                <i class="bi bi-star-fill"></i>
            @elseif($noteArrondie >= $i - 0.5)
                <i class="bi bi-star-half"></i>
            @else
                <i class="bi bi-star"></i>
            @endif
        @endfor
        <span class="stars-value">{{ number_format($note, 1) }}</span>
        @if(!is_null($count))
            <span class="stars-count text-muted">({{ $count }} avis)</span>
        @endif
    @else
        <span class="text-muted small">Pas encore d'avis</span>
    @endif
</span>
