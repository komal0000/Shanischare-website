<x-layouts.site title="Gallery">
    <x-page-header title="Photo gallery" subtitle="Life at Shanischare Multiple Campus." :crumbs="['Gallery' => route('gallery')]"/>
    <div class="wrap py-14">
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($albums as $album)
                <a href="{{ route('album', $album) }}" class="group overflow-hidden rounded-3xl border border-forest-900/10 bg-white">
                    <div class="aspect-[4/3] overflow-hidden bg-forest-800">
                        @if ($album->cover())<img src="{{ $album->cover() }}" alt="" loading="lazy" class="size-full object-cover transition duration-500 group-hover:scale-105">@endif
                    </div>
                    <div class="p-5">
                        <p class="text-lg font-semibold text-forest-900">{{ $album->title }}</p>
                        <p class="text-sm text-ink/60">{{ count($album->images ?? []) }} photos @if($album->album_date) · {{ bs_date($album->album_date) }} BS @endif</p>
                    </div>
                </a>
            @empty
                <p class="col-span-full rounded-3xl bg-white p-10 text-center text-ink/60 ring-1 ring-forest-900/10">Photos will be added soon.</p>
            @endforelse
        </div>
    </div>
</x-layouts.site>
