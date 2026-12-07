{{-- One form field. Needs $name, $field and $value. --}}
@php($id = 'f_'.$name)
@php($url = fn ($path) => App\Models\Content::url($path))
<div>
    @if ($field['type'] === 'checkbox')
        <input type="hidden" name="{{ $name }}" value="0">
        <label class="flex items-center gap-3 font-medium"><input type="checkbox" name="{{ $name }}" value="1" @checked($value) class="size-5 accent-forest-800"> {{ $field['label'] }}</label>
    @else
        <label for="{{ $id }}" class="font-medium text-slate-900">{{ $field['label'] }} @if(str_contains($field['rules'] ?? '', 'required'))<span class="text-red-600">*</span>@endif</label>
        @switch($field['type'])
            @case('textarea')
                <textarea id="{{ $id }}" name="{{ $name }}" rows="{{ in_array($name, ['stats', 'facilities', 'important_links', 'subjects']) ? 6 : 3 }}" class="field">{{ $value }}</textarea>
                @break
            @case('editor')
                <input id="{{ $id }}" type="hidden" name="{{ $name }}" value="{{ $value }}">
                <trix-editor input="{{ $id }}" class="mt-1.5 block"></trix-editor>
                @break
            @case('select')
                <select id="{{ $id }}" name="{{ $name }}" class="field">
                    <option value="">— None —</option>
                    @foreach ($field['options'] as $key => $label)
                        @php($optionValue = array_is_list($field['options']) ? $label : $key)
                        <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ $label }}</option>
                    @endforeach
                </select>
                @break
            @case('date')
                <input id="{{ $id }}" type="date" name="{{ $name }}" value="{{ $value instanceof Carbon\CarbonInterface ? $value->format('Y-m-d') : $value }}" class="field max-w-xs">
                @break
            @case('datetime')
                <input id="{{ $id }}" type="datetime-local" name="{{ $name }}" value="{{ $value instanceof Carbon\CarbonInterface ? $value->format('Y-m-d\TH:i') : ($value ?: ($name === 'published_at' ? now()->format('Y-m-d\TH:i') : '')) }}" class="field max-w-xs">
                @break
            @case('image')
            @case('file')
                <div class="mt-1.5 flex flex-wrap items-center gap-4 rounded-lg border border-dashed border-slate-300 p-4">
                    @if ($field['type'] === 'image')
                        <img id="{{ $id }}_preview" src="{{ $url($value) }}" alt="" @if(! $value) hidden @endif class="h-24 w-auto max-w-48 rounded-lg bg-slate-100 object-cover">
                    @elseif ($value)
                        <a href="{{ $url($value) }}" target="_blank" class="inline-flex items-center gap-2 rounded-lg bg-slate-100 px-3 py-2 text-sm font-medium"><x-icon name="document" class="size-4"/>{{ strtoupper(pathinfo($value, PATHINFO_EXTENSION)) }} file — open</a>
                    @endif
                    <div class="space-y-2">
                        <input id="{{ $id }}" type="file" name="{{ $name }}" @if($field['type'] === 'image') accept="image/*" data-preview="{{ $id }}_preview" @endif class="block text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-forest-800 file:px-4 file:py-2 file:font-semibold file:text-white">
                        @if ($value && ! str_contains($field['rules'] ?? '', 'required'))
                            <label class="flex items-center gap-2 text-sm text-red-700"><input type="checkbox" name="remove_{{ $name }}" value="1" class="accent-red-700"> Remove current file</label>
                        @endif
                    </div>
                </div>
                @break
            @case('images')
                <div class="mt-1.5 rounded-lg border border-dashed border-slate-300 p-4">
                    @if ($value)
                        <div class="mb-4 grid grid-cols-3 gap-3 sm:grid-cols-6">
                            @foreach ($value as $path)
                                <label class="group relative block cursor-pointer">
                                    <img src="{{ $url($path) }}" alt="" class="aspect-square w-full rounded-lg object-cover group-has-checked:opacity-30">
                                    <input type="checkbox" name="remove_{{ $name }}[]" value="{{ $path }}" class="absolute top-1.5 right-1.5 size-5 accent-red-700" aria-label="Remove photo {{ $loop->iteration }}">
                                </label>
                            @endforeach
                        </div>
                    @endif
                    <input id="{{ $id }}" type="file" name="{{ $name }}[]" accept="image/*" multiple class="block text-sm file:mr-3 file:rounded-lg file:border-0 file:bg-forest-800 file:px-4 file:py-2 file:font-semibold file:text-white">
                </div>
                @break
            @case('password')
                <input id="{{ $id }}" type="password" name="{{ $name }}" autocomplete="new-password" class="field max-w-md">
                @break
            @default
                <input id="{{ $id }}" type="{{ $field['type'] === 'number' ? 'number' : 'text' }}" name="{{ $name }}" value="{{ $value }}" class="field">
        @endswitch
    @endif
    @if (isset($field['help']))<p class="mt-1.5 text-sm text-slate-500">{{ $field['help'] }}</p>@endif
    @error($name)<p class="mt-1 text-sm text-red-700">{{ $message }}</p>@enderror
</div>
