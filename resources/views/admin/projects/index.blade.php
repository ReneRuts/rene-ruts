<x-admin.layout title="Projects">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-stone-900">Projects</h1>
        <a href="{{ route('admin.projects.create') }}"
            class="rounded-md bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-700">New project</a>
    </div>

    @if ($projects->isEmpty())
        <p class="mt-8 text-stone-500">No projects yet.</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-stone-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 text-stone-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Title</th>
                        <th class="px-4 py-3 font-medium">Order</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($projects as $project)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.projects.edit', $project) }}"
                                    class="font-medium text-stone-900 hover:underline">{{ $project->title }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $project->sort_order }}</td>
                            <td class="px-4 py-3">{{ $project->is_published ? 'Published' : 'Draft' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-4">
                                    <a href="{{ route('admin.projects.edit', $project) }}"
                                        class="text-stone-600 hover:text-stone-900">Edit</a>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}"
                                        onsubmit="return confirm('Delete this project?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-700 hover:text-red-900">Delete</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</x-admin.layout>
