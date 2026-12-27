<x-admin.layout title="New project">
    <h1 class="text-2xl font-semibold text-stone-900">New project</h1>

    <form method="POST" action="{{ route('admin.projects.store') }}" class="mt-8 space-y-5" enctype="multipart/form-data">
        @csrf
        @include('admin.projects._form', ['submit' => 'Create project'])
    </form>
</x-admin.layout>
