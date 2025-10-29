@props(['color' => '#10b981', 'percent' => 0, 'label' => '', 'value' => ''])

<div class="text-center">
    <div class="relative w-32 h-32">
        <svg class="w-32 h-32 transform -rotate-90">
            <circle cx="64" cy="64" r="54" stroke="#374151" stroke-width="10" fill="transparent" />
            <circle cx="64" cy="64" r="54" stroke="{{ $color }}" stroke-width="10" fill="transparent"
                stroke-dasharray="339.292"
                stroke-dashoffset="{{ 339.292 - (339.292 * $percent / 100) }}"
                stroke-linecap="round" />
        </svg>
        <div class="absolute inset-0 flex flex-col items-center justify-center">
            <span class="text-2xl font-bold" style="color: {{ $color }}">{{ round($percent) }}%</span>
            <span class="text-xs text-gray-400">{{ $label }}</span>
        </div>
    </div>
    @if($value)
        <p class="mt-2 text-sm text-gray-400">{{ $value }}</p>
    @endif
</div>
