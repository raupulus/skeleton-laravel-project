@props(['items' => []])

@if (! empty($items))
<nav aria-label="{{ __('messages.breadcrumb') }}" class="mb-6 text-sm text-gray-600">
    <ol class="flex flex-wrap items-center gap-1.5">
        @foreach ($items as $item)
            <li class="inline-flex items-center gap-1.5">
                @if (! $loop->last && ! empty($item['url']))
                    <a href="{{ $item['url'] }}" class="hover:text-indigo-600 transition">
                        {{ $item['name'] }}
                    </a>
                    <span aria-hidden="true" class="text-gray-400">/</span>
                @else
                    <span aria-current="page" class="font-medium text-gray-900">
                        {{ $item['name'] }}
                    </span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
@endif
