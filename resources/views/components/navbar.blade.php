@php
    $link = 'rounded-md px-3 py-2 text-sm font-medium text-gray-300 transition-colors hover:bg-gray-700 hover:text-white';
    $active = 'rounded-md px-3 py-2 text-sm font-medium bg-gray-800 text-white ring-1 ring-gray-700';
@endphp

<nav class="bg-gray-900 text-white shadow">
    {{-- Mobile: brand above the links. md and up: brand left, links right --}}
    <div class="mx-auto flex max-w-6xl flex-col gap-3 px-4 py-3 sm:px-6 md:flex-row md:items-center md:justify-between lg:px-8">
        <a href="{{ url('/') }}" class="text-lg font-bold tracking-tight text-white">Training Institute</a>

        <div class="flex flex-wrap items-center gap-1 sm:gap-2">
            @auth
                <a href="{{ route('courses.index') }}"
                   class="{{ request()->routeIs('courses.*') ? $active : $link }}">
                    Courses
                </a>
                <a href="{{ route('students.index') }}"
                   class="{{ request()->routeIs('students.*') ? $active : $link }}">
                    Students
                </a>

                <span class="px-3 py-2 text-sm text-gray-400">{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>

                {{-- Logout must be a POST request with a CSRF token --}}
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="{{ $link }} cursor-pointer border border-gray-600">Log Out</button>
                </form>
            @endauth

            @guest
                <a href="{{ route('register') }}"
                   class="{{ request()->routeIs('register') ? $active : $link }}">
                    Register
                </a>
                <a href="{{ route('login') }}"
                   class="{{ request()->routeIs('login') ? $active : $link }}">
                    Login
                </a>
            @endguest
        </div>
    </div>
</nav>
