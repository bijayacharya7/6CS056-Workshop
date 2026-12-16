<x-layouts.app title="Register">
    <div class="flex min-h-[55vh] items-center">
        <div class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            <h1 class="mb-6 text-2xl font-bold text-gray-900">Register</h1>
            <form method="POST" action="{{ route('register') }}">
                @csrf
                <x-form-input name="name" label="Name" />
                <x-form-input name="email" label="Email" type="email" />
                <x-form-input name="password" label="Password" type="password" />
                <x-form-input name="password_confirmation" label="Confirm Password" type="password" />
                <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center">
                    <button type="submit" class="cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Register</button>
                    <a href="{{ route('login') }}" class="text-sm font-medium text-blue-600 hover:text-blue-800">Already have an account?</a>
                </div>
            </form>
        </div>
    </div>
</x-layouts.app>
