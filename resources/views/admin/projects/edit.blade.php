<x-admin.layout title="Edit project">
    <h1 class="text-2xl font-semibold text-stone-900">Edit project</h1>

    <form method="POST" action="{{ route('admin.projects.update', $project) }}" class="mt-8 space-y-5" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.projects._form', ['submit' => 'Save changes'])
    </form>
</x-admin.layout>
