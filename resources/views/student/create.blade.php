<x-layouts.app title="Create Student">
    <div class="mx-auto w-full max-w-2xl">
        <div class="mb-6">
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">Create Student</h1>
            <p class="mt-1 text-sm text-gray-500">Fill in the details below to add a new student.</p>
        </div>

        <form action="{{ route('students.store') }}" method="POST"
              class="space-y-5 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            @csrf

            <x-students.form :student="new \App\Models\Student()" />

            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-5 sm:flex-row sm:justify-end">
                <x-button :href="route('students.index')" variant="secondary" class="w-full sm:w-auto">Cancel</x-button>
                <x-button type="submit" class="w-full sm:w-auto">Create Student</x-button>
            </div>
        </form>
    </div>
</x-layouts.app>
