@if ($errors->any())
    <div role="alert" class="rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
        <ul class="list-inside list-disc">
            @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    </div>
@endif

<x-admin.input name="title" label="Title" :value="$event->title" required maxlength="150" />

<div class="grid gap-5 sm:grid-cols-3">
    <div>
        <label for="type" class="block text-sm font-medium text-stone-700">Type</label>
        <select id="type" name="type"
            class="mt-1 block w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-stone-800 focus:outline-none">
            @foreach (\App\Enums\EventType::cases() as $type)
                <option value="{{ $type->value }}" @selected(old('type', $event->type?->value) === $type->value)>
                    {{ $type->adminLabel() }}</option>
            @endforeach
        </select>
    </div>
    <x-admin.input name="held_on" label="Date" type="date" :value="$event->held_on?->format('Y-m-d')" />
    <x-admin.input name="location" label="Location" :value="$event->location" />
</div>

<div class="grid gap-5 sm:grid-cols-2">
    <x-admin.input name="organizer_name" label="Organizer" :value="$event->organizer_name" />
    <x-admin.input name="organizer_url" label="Organizer URL" type="url" :value="$event->organizer_url"
        placeholder="https://" />
</div>

<x-admin.input name="url" label="Event URL" type="url" :value="$event->url" placeholder="https://"
    hint="Optional. The title on your site links here." />

<div class="grid gap-5 sm:grid-cols-2">
    <x-admin.textarea name="description_nl" label="Description (Dutch)" :value="$event->description_nl" />
    <x-admin.textarea name="description_en" label="Description (English)" :value="$event->description_en"
        hint="Optional. Falls back to the Dutch text." />
</div>

<fieldset x-data="{ people: @js(old('people', $event->people ?? [])) }" class="space-y-3">
    <legend class="text-sm font-medium text-stone-700">People you met / want to tag</legend>

    <template x-for="(person, index) in people" x-bind:key="index">
        <div class="flex flex-wrap items-start gap-2">
            <input type="text" x-model="person.name" x-bind:name="'people[' + index + '][name]'"
                placeholder="Name" maxlength="100"
                class="min-w-40 flex-1 rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-stone-800 focus:outline-none">
            <input type="text" x-model="person.linkedin_url" x-bind:name="'people[' + index + '][linkedin_url]'"
                placeholder="LinkedIn link, or just jane-doe" maxlength="255"
                class="min-w-56 flex-[2] rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-stone-800 focus:outline-none">
            <button type="button" x-on:click="people.splice(index, 1)"
                class="px-2 py-2 text-sm text-red-700 hover:text-red-900">Remove</button>
        </div>
    </template>

    <button type="button" x-on:click="people.push({ name: '', linkedin_url: '' })"
        class="text-sm text-stone-600 underline underline-offset-4 hover:text-stone-900">+ Add person</button>
</fieldset>

<fieldset x-data="{ links: @js(old('links', $event->links ?? [])) }" class="space-y-3">
    <legend class="text-sm font-medium text-stone-700">Other links (LinkedIn post, slides, websites...)</legend>

    <template x-for="(link, index) in links" x-bind:key="index">
        <div class="flex flex-wrap items-start gap-2">
            <input type="text" x-model="link.label" x-bind:name="'links[' + index + '][label]'"
                placeholder="Label" maxlength="80"
                class="min-w-40 flex-1 rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-stone-800 focus:outline-none">
            <input type="url" x-model="link.url" x-bind:name="'links[' + index + '][url]'" placeholder="https://"
                maxlength="255"
                class="min-w-56 flex-[2] rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-stone-800 focus:outline-none">
            <button type="button" x-on:click="links.splice(index, 1)"
                class="px-2 py-2 text-sm text-red-700 hover:text-red-900">Remove</button>
        </div>
    </template>

    <button type="button" x-on:click="links.push({ label: '', url: '' })"
        class="text-sm text-stone-600 underline underline-offset-4 hover:text-stone-900">+ Add link</button>
</fieldset>

<label class="flex items-center gap-2 text-sm">
    <input type="checkbox" name="is_published" value="1" @checked($errors->any() ? old('is_published') : $event->is_published)>
    Published
</label>

<div class="flex items-center gap-4 pt-2">
    <button type="submit"
        class="rounded-md bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-700">{{ $submit }}</button>
    <a href="{{ route('admin.events.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancel</a>
</div>
