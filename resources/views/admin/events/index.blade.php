<x-admin.layout title="Events">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-semibold text-stone-900">Events and Tech&amp;Meets</h1>
        <a href="{{ route('admin.events.create') }}"
            class="rounded-md bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-700">New event</a>
    </div>

    @if ($events->isEmpty())
        <p class="mt-8 text-stone-500">No events yet.</p>
    @else
        <div class="mt-6 overflow-x-auto rounded-lg border border-stone-200 bg-white">
            <table class="w-full text-left text-sm">
                <thead class="border-b border-stone-200 text-stone-500">
                    <tr>
                        <th class="px-4 py-3 font-medium">Title</th>
                        <th class="px-4 py-3 font-medium">Type</th>
                        <th class="px-4 py-3 font-medium">Date</th>
                        <th class="px-4 py-3 font-medium">Status</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @foreach ($events as $event)
                        <tr>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.events.edit', $event) }}"
                                    class="font-medium text-stone-900 hover:underline">{{ $event->title }}</a>
                            </td>
                            <td class="px-4 py-3">{{ $event->type->adminLabel() }}</td>
                            <td class="px-4 py-3">{{ $event->held_on?->format('Y-m-d') ?? '—' }}</td>
                            <td class="px-4 py-3">{{ $event->is_published ? 'Published' : 'Draft' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-4">
                                    <a href="{{ route('admin.events.edit', $event) }}"
                                        class="text-stone-600 hover:text-stone-900">Edit</a>
                                    <form method="POST" action="{{ route('admin.events.destroy', $event) }}"
                                        onsubmit="return confirm('Delete this event?')">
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
