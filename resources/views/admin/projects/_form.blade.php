<x-admin.input name="title" label="Title" :value="$project->title" required maxlength="120" />

<x-admin.input name="slug" label="URL name" :value="$project->slug"
    hint="Used in the address, e.g. /projecten/my-project. Leave empty to generate it from the title." />

<div>
    <label for="image" class="block text-sm font-medium text-stone-700">Image</label>
    <input id="image" name="image" type="file" accept="image/png,image/jpeg,image/webp"
        class="mt-1 block w-full text-sm">
    <p class="mt-1 text-xs text-stone-500">PNG, JPG or WebP, max 4 MB. A transparent PNG of a device mockup looks best
        on the gradient.</p>
    @error('image')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror

    @if ($project->imageUrl())
        <div class="mt-3 flex items-center gap-4">
            <div class="h-24 w-32 overflow-hidden rounded-md" style="background-image: {{ $project->theme->gradient() }}">
                <img src="{{ $project->imageUrl() }}" alt="" class="h-full w-full object-contain p-1">
            </div>
            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remove_image" value="1"> Remove current image
            </label>
        </div>
    @endif
</div>

<div>
    <label for="theme" class="block text-sm font-medium text-stone-700">Background gradient</label>
    <select id="theme" name="theme"
        class="mt-1 block w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-stone-800 focus:outline-none sm:w-64">
        @foreach (\App\Enums\ProjectTheme::cases() as $theme)
            <option value="{{ $theme->value }}" @selected(old('theme', $project->theme?->value) === $theme->value)>
                {{ $theme->label() }}</option>
        @endforeach
    </select>
    @error('theme')
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>

<div class="grid gap-5 sm:grid-cols-2">
    <x-admin.textarea name="description_nl" label="Description (Dutch)" :value="$project->description_nl"
        rows="6" hint="Leave a blank line between paragraphs." />
    <x-admin.textarea name="description_en" label="Description (English)" :value="$project->description_en"
        rows="6" hint="Optional. Falls back to the Dutch text." />
</div>

<div class="grid gap-5 sm:grid-cols-2">
    <x-admin.textarea name="highlights_nl" label="What I did (Dutch)" :value="$project->highlights_nl"
        rows="5" hint="One item per line." />
    <x-admin.textarea name="highlights_en" label="What I did (English)" :value="$project->highlights_en"
        rows="5" hint="Optional. Falls back to the Dutch list." />
</div>

<x-admin.input name="year" label="Year" type="number" min="1990" max="2100" :value="$project->year"
    class="sm:w-40" />

<div class="grid gap-5 sm:grid-cols-2">
    <x-admin.input name="url" label="Live URL" type="url" :value="$project->url" placeholder="https://" />
    <x-admin.input name="repository_url" label="Source code URL" type="url" :value="$project->repository_url"
        placeholder="https://github.com/..." />
</div>

<x-admin.input name="tags" label="Tags" :value="implode(', ', $project->tags ?? [])"
    hint="Comma separated, e.g. Laravel, Tailwind CSS" />

<div class="grid items-end gap-5 sm:grid-cols-2">
    <x-admin.input name="sort_order" label="Order" type="number" min="0" :value="$project->sort_order"
        hint="Lower numbers come first." />

    <label class="flex items-center gap-2 pb-2 text-sm">
        <input type="checkbox" name="is_published" value="1" @checked($errors->any() ? old('is_published') : $project->is_published)>
        Published
    </label>
</div>

<div class="flex items-center gap-4 pt-2">
    <button type="submit"
        class="rounded-md bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-700">{{ $submit }}</button>
    <a href="{{ route('admin.projects.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancel</a>
</div>
