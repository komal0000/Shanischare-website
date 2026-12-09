@php($input = 'mt-1.5 w-full rounded-xl border border-forest-900/15 bg-white px-4 py-3 focus:border-forest-700 focus:ring-2 focus:ring-forest-700/20 focus:outline-none')
<x-layouts.site title="Contact & Admission Inquiry">
    <x-page-header title="Contact us" subtitle="Visit the campus, call the office, or send a message. We reply by phone." :crumbs="['Contact' => route('contact')]"/>
    <div class="mx-auto grid max-w-7xl gap-10 px-4 py-14 sm:px-6 lg:grid-cols-[1fr_28rem]">
        <section id="inquiry" class="scroll-mt-28 bg-white p-6 ring-1 ring-forest-900/10 sm:p-10">
            <h2 class="text-2xl font-semibold text-forest-900 sm:text-3xl">Admission & general inquiry</h2>
            <p class="mt-2 text-ink/70">Fill in this form. The campus office will call you back.</p>
            @if (session('ok'))
                <p class="mt-6 flex items-start gap-3 rounded-2xl bg-forest-50 p-4 font-medium text-forest-900 ring-1 ring-forest-700/20" role="status"><x-icon name="check" class="mt-0.5 size-5 shrink-0 text-forest-700"/>{{ session('ok') }}</p>
            @endif
            <form method="POST" action="{{ route('contact.send') }}" class="mt-8 grid gap-5 sm:grid-cols-2">
                @csrf
                <div class="hidden" aria-hidden="true"><label>Website <input name="website" tabindex="-1" autocomplete="off"></label></div>
                <label class="block">
                    <span class="font-medium">Full name *</span>
                    <input name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" class="{{ $input }}">
                    @error('name')<span class="mt-1 block text-sm text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="block">
                    <span class="font-medium">Phone *</span>
                    <input name="phone" type="tel" value="{{ old('phone') }}" required maxlength="20" autocomplete="tel" placeholder="98XXXXXXXX" class="{{ $input }}">
                    @error('phone')<span class="mt-1 block text-sm text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="block">
                    <span class="font-medium">Email</span>
                    <input name="email" type="email" value="{{ old('email') }}" maxlength="150" autocomplete="email" class="{{ $input }}">
                    @error('email')<span class="mt-1 block text-sm text-red-700">{{ $message }}</span>@enderror
                </label>
                <label class="block">
                    <span class="font-medium">Interested in</span>
                    <select name="program" class="{{ $input }}">
                        <option value="">General question</option>
                        @foreach ($programs as $p)
                            <option value="{{ $p->short_name }}" @selected(old('program', request('program')) === $p->short_name)>{{ $p->short_name }} — {{ $p->name }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="block sm:col-span-2">
                    <span class="font-medium">Message *</span>
                    <textarea name="message" rows="5" required maxlength="2000" class="{{ $input }}">{{ old('message') }}</textarea>
                    @error('message')<span class="mt-1 block text-sm text-red-700">{{ $message }}</span>@enderror
                </label>
                <div class="sm:col-span-2">
                    <button class="inline-flex items-center gap-2 rounded-full bg-forest-800 px-8 py-3.5 font-semibold text-white hover:bg-forest-700">Send message <x-icon name="arrow" class="size-4"/></button>
                </div>
            </form>
        </section>
        <aside class="space-y-6">
            <div class=" bg-forest-900 p-8 text-white">
                <h2 class="text-2xl font-semibold">Campus office</h2>
                <ul class="mt-6 space-y-4">
                    <li class="flex gap-3"><x-icon name="pin" class="mt-1 size-5 shrink-0 text-gold-400"/>{{ setting('address') }}</li>
                    @foreach (array_filter([setting('phone'), ...explode(',', (string) setting('phone_2'))]) as $phone)
                        <li><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}" class="flex min-h-10 items-center gap-3 hover:text-gold-400"><x-icon name="phone" class="mt-0.5 size-5 shrink-0 text-gold-400"/>{{ trim($phone) }}</a></li>
                    @endforeach
                    @if (setting('email'))<li><a href="mailto:{{ setting('email') }}" class="flex min-h-10 items-center gap-3 break-all hover:text-gold-400"><x-icon name="mail" class="mt-0.5 size-5 shrink-0 text-gold-400"/>{{ setting('email') }}</a></li>@endif
                    @if (setting('office_hours'))<li class="flex gap-3"><x-icon name="clock" class="mt-0.5 size-5 shrink-0 text-gold-400"/>{{ setting('office_hours') }}</li>@endif
                </ul>
            </div>
            @if (setting('map_embed'))
                <iframe src="{{ setting('map_embed') }}" title="Campus location on the map" class="h-80 w-full ring-1 ring-forest-900/10" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            @endif
        </aside>
    </div>
</x-layouts.site>
