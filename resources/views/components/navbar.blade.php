<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ route('home') }}" class="text-lg font-semibold">Training Institute</a>
        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-1">
        @guest
            <a href="{{ route('register') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Register</a>
            <a href="{{ route('login') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Courses</a>
            <a href="{{ route('students.index') }}" class="rounded-md px-3 py-2 text-sm font-medium {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200 hover:bg-gray-800 hover:text-white' }}">Students</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full cursor-pointer rounded-md px-3 py-2 text-left text-sm font-medium text-gray-200 hover:bg-gray-800 hover:text-white md:w-auto md:text-center">Log Out</button>
            </form>
        @endauth
        </div>
    </div>
</nav>
