@props(['title', 'subtitle' => null, 'crumbs' => []])
<section class="bg-ink text-sand">
    <div class="wrap pt-10 pb-14 sm:pt-14 sm:pb-20">
        <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-x-2 text-small [&_a]:inline-flex [&_a]:min-h-10 [&_a]:items-center">
            <a href="{{ route('home') }}" class="link-ink">Home</a>
            @foreach ($crumbs as $label => $url)
                <span aria-hidden="true">/</span><a href="{{ $url }}" class="link-ink">{{ $label }}</a>
            @endforeach
        </nav>
        <h1 class="mt-6 max-w-5xl text-head leading-[1.05] font-medium">{{ $title }}</h1>
        @if ($subtitle)
            <p class="mt-5 max-w-2xl text-lead leading-snug">{{ $subtitle }}</p>
        @endif
        {{ $slot }}
    </div>
</section>
