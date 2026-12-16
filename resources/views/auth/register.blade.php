<x-layouts.app title="Register">
    <div class="mx-auto flex w-full max-w-md items-center md:min-h-[60vh]">
        <div class="w-full rounded-lg border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Register</h1>
            <p class="mt-1 text-sm text-gray-500">Create a staff account to manage courses and students.</p>

            <form action="{{ route('register.store') }}" method="POST" class="mt-6 space-y-5">
                @csrf

                <x-form-input name="name" label="Name" />

                <x-form-input name="email" label="Email" type="email" />

                <x-form-input name="password" label="Password" type="password" />

                <x-form-input name="password_confirmation" label="Confirm Password" type="password" />

                <x-button type="submit" class="w-full">Register</x-button>
            </form>

            <p class="mt-6 text-center text-sm text-gray-600">
                Already registered?
                <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-800 hover:underline">Log in</a>
            </p>
        </div>
    </div>
</x-layouts.app>
