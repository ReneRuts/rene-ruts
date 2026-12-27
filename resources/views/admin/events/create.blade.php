<x-admin.layout title="New event">
    <h1 class="text-2xl font-semibold text-stone-900">New event</h1>

    <form method="POST" action="{{ route('admin.events.store') }}" class="mt-8 space-y-5">
        @csrf
        @include('admin.events._form', ['submit' => 'Create event'])
    </form>
</x-admin.layout>
