@props([
    'review',
])

<div {{ $attributes->merge(['class' => 'bg-white p-6 rounded-lg border border-ivory-300 shadow-sm space-y-2']) }}>
    <div class="flex justify-between items-center">
        <span class="font-serif text-base text-obsidian-950 font-medium">
            {{ $review->customer_name ?: $review->reviewer_name }}
        </span>
        <div class="flex text-gold-500 text-xs" aria-label="{{ $review->rating }} out of 5 stars">
            @for($i = 0; $i < $review->rating; $i++)
                ★
            @endfor
            @for($i = $review->rating; $i < 5; $i++)
                <span class="text-gray-200">★</span>
            @endfor
        </div>
    </div>
    <p class="text-xs text-gray-600 font-light leading-relaxed">
        “{{ $review->comment ?: $review->review }}”
    </p>
    <span class="text-[10px] text-gray-400 block pt-1">Verified Patron</span>
</div>
