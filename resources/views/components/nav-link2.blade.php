{{-- current  "bg-gray-900 text-white px-3 py-2 rounded-md text-sm"--}}
{{-- default "text-gray-300 hover:bg-white/5 hover:text-white px-3 py-2 rounded-md text-sm --}}
@props(["href","current" => false,"ariaCurrent" => false])
@php
if($current){
    $classes = "bg-gray-900 text-white";
    $ariaCurrent = "page";
}else{
     $classes = "text-gray-300 hover:bg-white/5 hover:text-white";
}
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => "block px-3 py-2 rounded-md text-sm " . $classes, 'aria-current' => $ariaCurrent]) }}>{{ $slot }}</a>

{{-- class="px-3 py-2 rounded-md text-sm" --}}