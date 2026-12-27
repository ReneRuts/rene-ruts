<x-admin.layout title="Log in" :guest="true">
    <div class="mx-auto mt-16 max-w-sm">
        <h1 class="text-2xl font-semibold text-stone-900">Admin login</h1>

        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-5">
            @csrf

            <x-admin.input name="email" label="Email" type="email" required autofocus autocomplete="username" />
            <x-admin.input name="password" label="Password" type="password" required
                autocomplete="current-password" />

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember" value="1"> Remember me
            </label>

            <button type="submit"
                class="w-full rounded-md bg-stone-900 px-4 py-2 text-sm font-medium text-white hover:bg-stone-700">Log
                in</button>
        </form>
    </div>
</x-admin.layout>
