{{-- Section heading with red bar
    Props: label, title
--}}
<div class="mb-10">
    <div class="flex items-center gap-4 mb-6">
        <span class="inline-block w-5 h-10 bg-exclusive-red rounded"></span>
        <span class="text-exclusive-red font-semibold text-base">{{ $label ?? 'Today\'s' }}</span>
    </div>
    <div class="flex items-end justify-between flex-wrap gap-6">
        <h2 class="text-2xl md:text-4xl font-semibold tracking-wider">{{ $title ?? 'Heading' }}</h2>
        {{ $slot ?? '' }}
    </div>
</div>
