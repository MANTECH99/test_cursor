@props(['title' => null])

<x-layouts.mobile :title="$title">
    {{ $slot }}
</x-layouts.mobile>

