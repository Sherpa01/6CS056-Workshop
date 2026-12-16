<x-layouts.app title="Log In">
    {{-- Full width on mobile, a narrow centred panel on larger screens --}}
    <div class="mx-auto flex w-full max-w-md items-center md:min-h-[60vh]">
        <div class="w-full rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Log In</h1>
            <p class="mt-1 text-sm text-gray-500">Welcome back. Enter your email and password to continue.</p>

            <form action="{{ route('login.store') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <x-form-input name="email" label="Email" type="email" />

                <x-form-input name="password" label="Password" type="password" />

                <x-button type="submit" class="w-full">Log In</x-button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Need an account?
                <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Register</a>
            </p>
        </div>
    </div>
</x-layouts.app>
