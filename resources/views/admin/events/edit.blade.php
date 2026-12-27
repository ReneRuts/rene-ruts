<x-admin.layout title="Edit event">
    <h1 class="text-2xl font-semibold text-stone-900">Edit event</h1>

    <form method="POST" action="{{ route('admin.events.update', $event) }}" class="mt-8 space-y-5">
        @csrf
        @method('PUT')
        @include('admin.events._form', ['submit' => 'Save changes'])
    </form>
</x-admin.layout>
