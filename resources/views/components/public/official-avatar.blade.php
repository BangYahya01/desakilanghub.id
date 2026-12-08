@props([
    'official' => null,
    'size' => 'h-9 w-9',
    'rounded' => 'rounded-full',
    'text' => 'text-[10px]',
])

@if ($official?->photo_url)
    <img src="{{ $official->photo_url }}" alt="Foto {{ $official->name }}"
        {{ $attributes->merge(['class' => "$size $rounded shrink-0 object-cover ring-1 ring-black/5"]) }}>
@else
    <span
        {{ $attributes->merge(['class' => "flex $size $rounded shrink-0 items-center justify-center bg-[#eaf3fe] $text font-bold text-[#2f80ed] ring-1 ring-black/5"]) }}>
        {{ $official?->initials ?? '?' }}
    </span>
@endif
