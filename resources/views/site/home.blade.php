@use('App\Models\Content')
@use('App\Models\Setting')
@php
    $titleLines = array_map('trim', explode('|', setting('hero_title', 'Study at | Shanischare')));
    $slides = collect(['hero_image', 'hero_image_2', 'hero_image_3', 'hero_image_4'])->map(fn ($key) => setting($key))->filter()->values();
    $captions = array_map('trim', preg_split('/\R/', (string) setting('hero_captions')));
    $stats = Setting::rows(setting('stats'));
    $points = Setting::rows(setting('about_points'));
    $facilities = Setting::rows(setting('facilities'));
    $discounts = Setting::rows(setting('gpa_discounts'));
    $teachers = $faces->where('group', 'teaching')->count();
    $staff = $faces->where('group', 'non_teaching')->count();
    $chief = $faces->firstWhere('group', 'admin');
    $excerpt = fn ($html, $words) => Str::words(trim(preg_replace('/\s+/', ' ', strip_tags(str_replace(['</p>', '<br>'], ' ', (string) $html)))), $words);
@endphp
<x-layouts.site>
    {{-- Latest notices: the list is printed twice so the loop has no gap; the copy is hidden from screen readers --}}
    @if ($latestNotices->isNotEmpty())
        <section class="flex h-12 bg-ink text-sand" aria-labelledby="latest-title">
            <h2 id="latest-title" class="flex shrink-0 items-center bg-forest-950 px-5 text-small font-semibold sm:px-8">Latest notices</h2>
            <div class="marquee">
                @foreach ([false, true] as $copy)
                    <ul class="marquee-list" @if ($copy) aria-hidden="true" inert @endif>
                        @foreach ($latestNotices as $notice)
                            <li><a href="{{ $notice->link() }}" class="link-ink inline-flex items-baseline gap-3 whitespace-nowrap"><span class="font-semibold">{{ $notice->title }}</span><span class="text-small tabular-nums opacity-80">{{ bs_date($notice->published_at, 'd F Y') }}</span></a></li>
                        @endforeach
                    </ul>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Hero: campus photos that fade into each other, with the headline on top --}}
    <section @class(['relative min-h-[34rem] overflow-clip bg-ink text-sand', $latestNotices->isEmpty() ? 'h-[calc(100svh-4.5rem)]' : 'h-[calc(100svh-7.5rem)]']) data-slider aria-label="Campus photos">
        @foreach ($slides as $i => $slide)
            <figure data-slide @class(['absolute inset-0 transition-opacity duration-1000', 'opacity-0' => $i > 0])>
                <img src="{{ Content::url($slide) }}" alt="{{ $captions[$i] ?? '' }}" class="drift size-full object-cover" @if ($i) loading="lazy" @else fetchpriority="high" @endif>
            </figure>
        @endforeach
        <div class="absolute inset-0 bg-black/45"></div>
        <div class="wrap relative flex h-full flex-col justify-end pb-10 sm:pb-14">
            <p class="text-lead font-semibold" data-load style="--d: 150ms">{{ setting('affiliation') }}, since 2064 BS</p>
            <h1 class="lines mt-3 max-w-5xl text-[clamp(3rem,8vw,8rem)] leading-[0.95] font-medium tracking-[-0.03em]">
                @foreach ($titleLines as $i => $line)
                    <span class="line"><span data-line style="--i: {{ $i }}">{{ $line }}</span></span>
                @endforeach
            </h1>
            <p class="mt-6 max-w-xl text-lead leading-snug" data-load style="--d: 480ms">{{ setting('hero_text') }}</p>
            <div class="mt-8 flex flex-wrap gap-3" data-load style="--d: 560ms">
                <a href="#apply" class="btn !bg-sand !text-ink hover:!bg-slip">Apply for admission</a>
                <a href="{{ route('programs.index') }}" class="inline-flex items-center px-6 py-3.5 font-semibold border-2 border-sand transition hover:bg-sand hover:text-ink">Our programs</a>
            </div>
            @if ($slides->count() > 1)
                <div class="mt-10 flex flex-wrap items-center justify-between gap-4">
                    <p class="text-small" data-caption aria-live="polite">{{ $captions[0] ?? '' }}</p>
                    <div class="flex gap-2">
                        @foreach ($slides as $i => $slide)
                            <button type="button" data-dot="{{ $i }}" aria-label="Show photo {{ $i + 1 }}" class="h-10 w-10 bg-sand/40 bg-clip-content py-[17px] transition-colors aria-[current=true]:bg-sand"></button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>
    </section>

    {{-- Notice board: one notice per poster line --}}
    <section class="bg-sand-deep py-20 sm:py-28" aria-labelledby="notices-title">
        <div class="wrap">
            <div class="flex flex-wrap items-baseline justify-between gap-4" data-reveal>
                <h2 id="notices-title" class="text-head leading-none font-medium">Notice board</h2>
                <a href="{{ route('notices.index') }}" class="link-ink inline-flex min-h-10 items-center text-lead font-semibold">Every notice, newest first</a>
            </div>
            <ol class="mt-10">
                @foreach ($notices as $notice)
                    <li data-reveal style="--i: {{ $loop->index }}">
                        <a href="{{ $notice->link() }}" class="group grid gap-1 py-3 sm:grid-cols-[1fr_auto] sm:items-baseline sm:gap-8">
                            <span class="text-head leading-[1.15] font-medium text-balance transition-transform duration-300 group-hover:translate-x-2">{{ $notice->title }}</span>
                            <span class="text-lead tabular-nums">{{ bs_date($notice->published_at, 'd F Y') }}{{ $notice->category ? ', '.$notice->category : '' }}</span>
                        </a>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- About: a photograph beside the campus story --}}
    <section class="wrap grid gap-12 py-20 sm:py-28 lg:grid-cols-2 lg:items-center lg:gap-20" aria-labelledby="about-title">
        @if (setting('about_image'))
            <img src="{{ Content::url(setting('about_image')) }}" alt="A student receives her prize at the 12th general assembly" class="aspect-[4/3] w-full object-cover" loading="lazy" data-reveal>
        @endif
        <div>
            <h2 id="about-title" class="text-head leading-none font-medium" data-reveal>{{ setting('about_title') }}</h2>
            <p class="mt-6 text-lead leading-snug" data-reveal style="--i: 1">{{ setting('about_text') }}</p>
            <div class="mt-10 grid gap-8 sm:grid-cols-2">
                @foreach ($points as $point)
                    <div data-reveal style="--i: {{ $loop->index + 2 }}">
                        <h3 class="text-lead font-semibold">{{ $point[0] }}</h3>
                        <p class="mt-2">{{ $point[1] ?? '' }}</p>
                    </div>
                @endforeach
            </div>
            <a href="{{ route('page', 'introduction') }}" class="btn mt-10">Read our story</a>
        </div>
    </section>

    {{-- One figure owns the screen --}}
    @if (setting('feature_figure'))
        <section class="bg-sand-deep" aria-labelledby="figure-title">
            <div class="wrap grid gap-12 py-20 sm:py-28 lg:grid-cols-2">
                <div class="flex flex-col justify-center gap-8 sm:gap-12">
                    <h2 id="figure-title" class="text-head leading-none font-medium" data-reveal>{{ setting('feature_title') }}</h2>
                    <div data-reveal style="--i: 1">
                        <p class="text-[clamp(7rem,20vw,18rem)] leading-[0.8] font-medium tracking-[-0.05em] tabular-nums">{{ setting('feature_figure') }}<span class="text-[0.4em] tracking-normal">{{ setting('feature_unit') }}</span></p>
                        <p class="mt-6 max-w-[32ch] text-lead">{{ setting('feature_caption') }}</p>
                    </div>
                </div>
                <div class="flex flex-col justify-between gap-12">
                    @if (setting('feature_image'))
                        <img src="{{ Content::url(setting('feature_image')) }}" alt="First-year students at their orientation" class="aspect-[16/9] w-full object-cover" loading="lazy" data-reveal style="--i: 1">
                    @endif
                    @if ($stats)
                        <ul class="grid grid-cols-2 gap-x-6 gap-y-8 sm:gap-x-10">
                            @foreach ($stats as $stat)
                                <li data-reveal style="--i: {{ $loop->index + 2 }}">
                                    <span class="block text-head leading-none font-medium tabular-nums">{{ $stat[0] }}</span>
                                    <span class="mt-2 block">{{ $stat[1] ?? '' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Programs: one card per degree, then the facilities --}}
    <section class="wrap py-20 sm:py-28" aria-labelledby="programs-title">
        <div class="flex flex-wrap items-baseline justify-between gap-4" data-reveal>
            <h2 id="programs-title" class="text-head leading-none font-medium">Two degrees, taught at home</h2>
            <a href="{{ route('programs.index') }}" class="link-ink inline-flex min-h-10 items-center text-lead font-semibold">Subjects, eligibility and fees</a>
        </div>
        <div class="mt-12 grid gap-6 lg:grid-cols-2">
            @foreach ($programs as $program)
                <a href="{{ route('programs.show', $program->slug) }}" class="group flex flex-col bg-ink p-8 text-sand transition-colors hover:bg-forest-950 sm:p-12" data-reveal style="--i: {{ $loop->index }}">
                    <span class="text-[clamp(3.5rem,7vw,6rem)] leading-none font-medium">{{ $program->short_name }}</span>
                    <span class="mt-4 text-lead font-semibold">{{ $program->name }}</span>
                    <span class="mt-1">{{ collect([$program->faculty, $program->duration])->filter()->implode(', ') }}</span>
                    <span class="mt-6 max-w-xl">{{ $program->summary }}</span>
                    <span class="mt-auto pt-10 font-semibold underline decoration-transparent underline-offset-4 transition group-hover:decoration-current">Read about {{ $program->short_name }}</span>
                </a>
            @endforeach
        </div>
        @if ($facilities)
            <ul class="mt-16 grid gap-10 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($facilities as $facility)
                    <li data-reveal style="--i: {{ $loop->index }}">
                        <h3 class="text-lead font-semibold">{{ $facility[0] }}</h3>
                        <p class="mt-2">{{ $facility[1] ?? '' }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    {{-- Messages from the Chairman and the Campus Chief --}}
    @if ($messages->isNotEmpty())
        <section class="bg-slip py-20 sm:py-28" aria-labelledby="messages-title">
            <div class="wrap">
                <h2 id="messages-title" class="text-head leading-none font-medium" data-reveal>Messages from our leaders</h2>
                <div class="mt-12 grid gap-14 lg:grid-cols-2 lg:gap-16">
                    @foreach ($messages as $person)
                        {{-- Phone: small photo beside the name, message below. Wider: tall photo beside everything. --}}
                        <article class="grid grid-cols-[6rem_1fr] items-center gap-x-5 gap-y-6 sm:grid-cols-[12rem_1fr] sm:grid-rows-[auto_1fr] sm:items-start sm:gap-x-8 sm:gap-y-5" data-reveal style="--i: {{ $loop->index + 1 }}">
                            @if ($person->photo)
                                <img src="{{ Content::url($person->photo) }}" alt="{{ $person->name }}" class="aspect-[4/5] w-full object-cover sm:row-span-2" loading="lazy">
                            @endif
                            <div @class(['col-span-2' => ! $person->photo, 'sm:col-start-2' => $person->photo])>
                                <h3 class="text-lead font-semibold">{{ $person->name }}</h3>
                                <p>{{ $person->designation }}</p>
                            </div>
                            <div @class(['col-span-2', 'sm:col-span-1 sm:col-start-2' => $person->photo])>
                                <p>{{ $excerpt($person->message, 60) }}</p>
                                <a href="{{ route('message', $person) }}" class="link-ink mt-5 inline-flex min-h-10 items-center font-semibold">Read the full message</a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- The people: every teacher and staff member, by photograph --}}
    @if ($faces->isNotEmpty())
        <section class="bg-sand-deep py-20 sm:py-28" aria-labelledby="people-title">
            <div class="wrap grid gap-10 lg:grid-cols-[26rem_1fr] lg:gap-16">
                <div data-reveal>
                    <h2 id="people-title" class="text-head leading-none font-medium">Who teaches you</h2>
                    <p class="mt-6">{{ $chief ? $chief->name.', '.$chief->designation.', leads' : 'The campus has' }} {{ $teachers }} teachers and {{ $staff }} staff.</p>
                    <a href="{{ route('team') }}" class="link-ink mt-5 inline-flex min-h-10 items-center font-semibold">Every name and role</a>
                </div>
                <ul class="grid grid-cols-4 sm:grid-cols-6 xl:grid-cols-8">
                    @foreach ($faces as $face)
                        <li class="group relative aspect-square overflow-clip bg-sand" data-reveal style="--i: {{ $loop->index % 8 }}">
                            <img src="{{ Content::url($face->photo) }}" alt="{{ $face->name }}, {{ $face->designation }}" title="{{ $face->name }}, {{ $face->designation }}" class="size-full object-cover grayscale transition duration-300 group-hover:scale-105 group-hover:grayscale-0" loading="lazy">
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Campus life: news photographs that slide over each other --}}
    @if ($news->isNotEmpty())
        <section aria-labelledby="life-title">
            <div class="wrap relative z-10 -mb-16 grid sm:grid-cols-[58%_1fr]">
                <div class="hidden sm:block"></div>
                <div class="bg-sand p-6 pb-20" data-reveal>
                    <h2 id="life-title" class="text-head leading-none font-medium">Campus life</h2>
                    <p class="mt-4 max-w-xs">Trainings, tours and service days, told by the people who were there.</p>
                    <a href="{{ route('gallery') }}" class="link-ink mt-4 inline-flex min-h-10 items-center font-semibold">Open the photo gallery</a>
                </div>
            </div>
            <div>
                @foreach ($news as $post)
                    <a href="{{ $post->link() }}" class="sticky top-0 block h-[88svh] overflow-clip bg-ink sm:h-[100svh]">
                        <img src="{{ Content::url($post->image) }}" alt="" class="size-full object-cover" loading="lazy">
                        <span class="absolute inset-x-0 bottom-0 bg-ink/85 px-5 py-5 text-sand sm:px-8">
                            <span class="wrap block !px-0 font-semibold">{{ $post->title }}, {{ bs_date($post->published_at, 'F Y') }}</span>
                        </span>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Admission inquiry: type a GPA and the discount appears --}}
    <section id="apply" class="wrap scroll-mt-24 py-24 sm:py-32" aria-labelledby="apply-title">
        <form method="POST" action="{{ route('contact.send') }}" class="relative mx-auto grid max-w-6xl bg-ink text-sand lg:grid-cols-[46%_1fr]" data-discounts='@json($discounts)'>
            @csrf
            <div class="flex min-w-0 flex-col justify-between gap-10 p-5 sm:p-12">
                <div>
                    <h2 id="apply-title" class="text-head leading-none font-medium">Admission inquiry</h2>
                    <p class="mt-5">{{ setting('admission_text') }}</p>
                </div>
                <div aria-live="polite">
                    <p class="text-head leading-none font-medium" data-discount>Type your GPA</p>
                    <p class="mt-3">Check your GPA discount: type your +2 GPA in the form.</p>
                    <p class="mt-1 text-small">@foreach ($discounts as $d)GPA {{ $d[0] }} to {{ $d[1] ?? '' }}: Rs {{ number_format((int) ($d[2] ?? 0)) }} off. @endforeach</p>
                </div>
            </div>
            <div class="grid min-w-0 content-center gap-2.5 border-t-2 border-sand/20 p-5 sm:p-12 lg:border-t-0 lg:border-l-2">
                @if (session('ok'))
                    <p class="bg-sand p-4 font-semibold text-ink" role="status">{{ session('ok') }}</p>
                @endif
                <div class="hidden" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
                <label class="sr-only" for="c-name">Full name</label>
                <input id="c-name" name="name" required maxlength="120" autocomplete="name" placeholder="Full name" value="{{ old('name') }}" class="h-13 w-full min-w-0 bg-ink-soft px-4 text-sand placeholder:text-sand/75 focus:bg-forest-700 focus:outline-none">
                <label class="sr-only" for="c-phone">Phone</label>
                <input id="c-phone" name="phone" type="tel" required maxlength="20" autocomplete="tel" placeholder="Phone, for example 98XXXXXXXX" value="{{ old('phone') }}" class="h-13 w-full min-w-0 bg-ink-soft px-4 text-sand placeholder:text-sand/75 focus:bg-forest-700 focus:outline-none">
                <label class="sr-only" for="c-program">Program</label>
                <select id="c-program" name="program" class="h-13 w-full min-w-0 bg-ink-soft px-4 text-sand focus:bg-forest-700 focus:outline-none">
                    @foreach ($programs as $p)<option value="{{ $p->short_name }}">{{ $p->name }} ({{ $p->short_name }})</option>@endforeach
                </select>
                <label class="sr-only" for="c-gpa">Your +2 GPA</label>
                <input id="c-gpa" name="gpa" type="number" step="0.01" min="0" max="4" inputmode="decimal" placeholder="Your +2 GPA, for example 3.45" value="{{ old('gpa') }}" class="h-13 w-full min-w-0 bg-ink-soft px-4 text-sand placeholder:text-sand/75 focus:bg-forest-700 focus:outline-none">
                @if ($errors->any())<p class="text-small" role="alert">{{ $errors->first() }}</p>@endif
                <button class="mt-2 h-14 bg-sand font-semibold text-ink transition hover:bg-slip active:scale-[0.98]">Send my inquiry</button>
            </div>
        </form>
    </section>

    @if ($popup)
        <dialog id="popup" data-popup="{{ $popup->id }}-{{ $popup->updated_at->timestamp }}" class="m-auto w-[min(34rem,calc(100%-2rem))] bg-slip p-0 text-ink backdrop:bg-ink/70">
            @if ($popup->image)<img src="{{ Content::url($popup->image) }}" alt="" class="max-h-[60vh] w-full object-contain">@endif
            <div class="p-7">
                <h2 class="text-lead font-semibold">{{ $popup->title }}</h2>
                <p class="mt-2 text-small">{{ bs_date($popup->published_at, 'd F Y') }}</p>
                <div class="mt-6 flex gap-3">
                    <a href="{{ $popup->link() }}" class="btn">Read the notice</a>
                    <form method="dialog"><button class="px-6 py-3.5 font-semibold" autofocus>Close</button></form>
                </div>
            </div>
        </dialog>
    @endif
</x-layouts.site>
