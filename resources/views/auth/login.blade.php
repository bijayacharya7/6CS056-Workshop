<x-layouts.app title="Login">
    <div class="flex min-h-[55vh] items-center">
        <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Login</h1>
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <button type="submit" class="mt-2 w-full cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto">Login</button>
            </form>
        </div>
    </div>
</x-layouts.app>
