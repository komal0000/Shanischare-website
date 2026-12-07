<x-admin.layout title="Site settings">
    <form method="POST" enctype="multipart/form-data" action="{{ route('admin.settings') }}" class="max-w-4xl space-y-6">
        @csrf
        @foreach ($groups as $group => $fields)
            <section class="space-y-6 rounded-xl bg-white p-6 ring-1 ring-slate-200">
                <h2 class="text-lg font-semibold text-slate-900">{{ $group }}</h2>
                @foreach ($fields as $name => $field)
                    @include('admin.field', ['value' => old($name, $values[$name] ?? null)])
                @endforeach
            </section>
        @endforeach
        <div class="sticky bottom-0 flex gap-3 border-t border-slate-200 bg-slate-50/95 py-4 backdrop-blur">
            <button class="btn-primary"><x-icon name="check" class="size-4"/>Save settings</button>
        </div>
    </form>
</x-admin.layout>
