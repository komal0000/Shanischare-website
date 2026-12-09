<x-layouts.site :title="$page->title" :description="$page->excerpt" :image="App\Models\Content::url($page->image)">
    <x-page-header :title="$page->title" :subtitle="$page->excerpt" :crumbs="[App\Models\Page::MENUS[$page->menu] ?? 'About' => route('page', $page->slug)]"/>
    <div class="mx-auto grid max-w-7xl gap-12 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_18rem]">
        <article>
            @if ($page->image)
                <img src="{{ App\Models\Content::url($page->image) }}" alt="" class="mb-10 w-full rounded-3xl object-cover">
            @endif
            <div class="prose-campus max-w-3xl">{!! $page->body !!}</div>
        </article>
        <x-side-links :menu="$page->menu"/>
    </div>
</x-layouts.site>
