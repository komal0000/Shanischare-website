<x-layouts.site :title="'Message from the '.$person->designation">
    <x-page-header :title="'Message from the '.$person->designation" :crumbs="['Team & Committee' => route('team')]"/>
    <div class="mx-auto grid max-w-5xl gap-12 px-4 py-14 sm:px-6 md:grid-cols-[16rem_1fr]">
        <div class="md:sticky md:top-28 md:self-start">
            <x-person-card :person="$person->replicate()->fill(['message' => null])"/>
        </div>
        <article class="prose-campus">{!! $person->message !!}</article>
    </div>
</x-layouts.site>
