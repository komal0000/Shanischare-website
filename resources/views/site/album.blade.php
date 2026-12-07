<x-layouts.site :title="$album->title" :description="$album->description" :image="$album->cover()">
    <x-page-header :title="$album->title" :subtitle="$album->description" :crumbs="['Gallery' => route('gallery')]"/>
    <div class="wrap py-14">
        <div class="columns-1 gap-4 sm:columns-2 lg:columns-3 [&>a]:mb-4">
            @foreach ($album->images ?? [] as $image)
                <a href="{{ App\Models\Content::url($image) }}" target="_blank" class="block overflow-hidden rounded-2xl bg-forest-100 break-inside-avoid">
                    <img src="{{ App\Models\Content::url($image) }}" alt="{{ $album->title }} photo {{ $loop->iteration }}" loading="lazy" class="w-full transition duration-500 hover:scale-[1.03]">
                </a>
            @endforeach
        </div>
    </div>
</x-layouts.site>
