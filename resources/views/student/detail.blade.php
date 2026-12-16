<x-layouts.app title="Student Details">
    <div class="mx-auto w-full max-w-3xl">
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600">Student #{{ $student->id }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $student->name }}</h1>
            </div>
            <div class="flex gap-3">
                <x-button :href="route('students.index')" variant="secondary" class="flex-1 sm:flex-none">Back to Students</x-button>
                <x-button :href="route('students.edit', $student)" class="flex-1 sm:flex-none">Edit Student</x-button>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">
                <div>
                    <dt class="text-sm text-gray-500">Email</dt>
                    <dd class="mt-1 font-medium break-all text-gray-900">{{ $student->email }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Phone</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $student->phone }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Date of Birth</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $student->date_of_birth?->format('d M Y') ?? 'Not provided' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Age</dt>
                    <dd class="mt-1 text-xl font-semibold text-gray-900">{{ $student->age ?? 'Not available' }}</dd>
                </div>
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Address</dt>
                    <dd class="mt-1 text-gray-900">{{ $student->address ?: 'Not provided' }}</dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>
