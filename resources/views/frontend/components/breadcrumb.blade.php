{{-- Breadcrumb
    Props: items = [ ['label' => 'Home', 'url' => '/'], ['label' => 'About', 'url' => null] ]
           right = optional html on the right (e.g. welcome message)
--}}
@php
    $items = $items ?? [];
@endphp
<div class="max-w-[1200px] mx-auto px-4 py-20">
    <div class="flex items-center justify-between flex-wrap gap-4">
        <nav class="flex items-center text-sm gap-3">
            @foreach($items as $i => $item)
                @if($i < count($items) - 1)
                    <a href="{{ $item['url'] ?? '#' }}" class="text-text-2">{{ $item['label'] }}</a>
                    <span class="text-text-2">/</span>
                @else
                    <span class="text-black">{{ $item['label'] }}</span>
                @endif
            @endforeach
        </nav>
        @isset($right)
            <div>{!! $right !!}</div>
        @endisset
    </div>
</div>
