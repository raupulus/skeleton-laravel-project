@props(['content' => null])

@if (is_array($content))
    @foreach ($content as $block)
        @continue(! is_array($block))
        @php
            $type = $block['type'] ?? 'text';
            $data = is_array($block['data'] ?? null) ? $block['data'] : [];
        @endphp

        @switch($type)
            @case('image')
                @php
                    $imagePath = $data['image'] ?? null;
                    $imageUrl = is_string($imagePath) && str_starts_with($imagePath, 'http') ? $imagePath : media_url($imagePath);
                @endphp
                @if ($imageUrl)
                    <figure class="my-8">
                        <img
                            src="{{ $imageUrl }}"
                            alt="{{ $data['alt'] ?? '' }}"
                            loading="lazy"
                            decoding="async"
                            class="w-full h-auto rounded-xl shadow-sm object-cover aspect-video"
                        >
                        @if (! empty($data['caption']))
                            <figcaption class="mt-2 text-center text-sm text-gray-600">
                                {{ $data['caption'] }}
                            </figcaption>
                        @endif
                    </figure>
                @endif
                @break

            @case('video')
                @php
                    $rawUrl = is_string($data['url'] ?? null) ? trim($data['url']) : '';
                    $embedUrl = null;
                    if ($rawUrl !== '' && preg_match('#^https?://#i', $rawUrl) === 1) {
                        if (preg_match('#(?:youtube\.com/watch\?(?:.*&)?v=|youtu\.be/|youtube(?:-nocookie)?\.com/embed/)([A-Za-z0-9_-]{6,20})#i', $rawUrl, $ytMatch)) {
                            $embedUrl = 'https://www.youtube-nocookie.com/embed/'.$ytMatch[1];
                        } elseif (preg_match('#vimeo\.com/(?:video/)?(\d+)#i', $rawUrl, $vimeoMatch)) {
                            $embedUrl = 'https://player.vimeo.com/video/'.$vimeoMatch[1];
                        }
                    }
                @endphp
                @if ($embedUrl)
                    <div class="my-8">
                        <div class="relative w-full aspect-video rounded-xl overflow-hidden shadow-sm bg-gray-900">
                            <iframe
                                src="{{ $embedUrl }}"
                                title="{{ $data['caption'] ?? __('messages.video_embed') }}"
                                class="absolute top-0 left-0 w-full h-full border-0"
                                referrerpolicy="strict-origin-when-cross-origin"
                                allowfullscreen
                                loading="lazy"
                            ></iframe>
                        </div>
                        @if (! empty($data['caption']))
                            <p class="mt-2 text-center text-sm text-gray-600">{{ $data['caption'] }}</p>
                        @endif
                    </div>
                @endif
                @break

            @case('cta')
                @php
                    $rawButtonUrl = is_string($data['button_url'] ?? null) ? trim($data['button_url']) : '';
                    $safeButtonUrl = (str_starts_with($rawButtonUrl, '/') && ! str_starts_with($rawButtonUrl, '//')) || preg_match('#^https?://#i', $rawButtonUrl) === 1
                        ? url($rawButtonUrl)
                        : route('contact');
                @endphp
                <section class="my-10 p-6 sm:p-10 rounded-2xl bg-gray-50 border border-gray-200 shadow-sm text-center">
                    @if (! empty($data['title']))
                        <h2 class="text-2xl font-bold text-gray-900 mb-3">{{ $data['title'] }}</h2>
                    @endif
                    @if (! empty($data['description']))
                        <p class="text-gray-600 max-w-2xl mx-auto mb-6">{{ $data['description'] }}</p>
                    @endif
                    @if (! empty($data['button_text']))
                        <x-primary-button :href="$safeButtonUrl" variant="indigo" class="px-6 py-3 text-sm">
                            {{ $data['button_text'] }}
                        </x-primary-button>
                    @endif
                </section>
                @break

            @case('quote')
                @if (! empty($data['quote'] ?? $data['content'] ?? null))
                    <blockquote class="my-8 border-l-4 border-indigo-600 pl-5 italic text-gray-700">
                        <p class="text-lg leading-relaxed">{{ $data['quote'] ?? $data['content'] }}</p>
                        @if (! empty($data['author']))
                            <footer class="mt-2 not-italic text-sm font-semibold text-gray-900">— {{ $data['author'] }}</footer>
                        @endif
                    </blockquote>
                @endif
                @break

            @default
                @if (! empty($data['content'] ?? $data['body'] ?? null))
                    <div class="prose max-w-none my-6">
                        {!! $data['content'] ?? $data['body'] !!}
                    </div>
                @endif
        @endswitch
    @endforeach
@elseif (is_string($content) && $content !== '')
    <div class="prose max-w-none">
        {!! \App\Services\MarkdownService::toSafeHtml($content) !!}
    </div>
@endif
