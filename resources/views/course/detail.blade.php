<x-layouts.app title="Course Details">
    <div class="mx-auto w-full max-w-3xl">
        {{-- Heading and actions: stacked on mobile, side by side from sm up --}}
        <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <p class="text-sm font-medium text-blue-600">Course #{{ $course->id }}</p>
                <h1 class="text-2xl font-bold tracking-tight text-gray-900">{{ $course->name }}</h1>
            </div>
            <div class="flex gap-3">
                <x-button :href="route('courses.index')" variant="secondary" class="flex-1 sm:flex-none">Back to Courses</x-button>
                <x-button :href="route('courses.edit', $course)" class="flex-1 sm:flex-none">Edit Course</x-button>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            {{-- One column on mobile, two columns from md up --}}
            <dl class="grid grid-cols-1 gap-x-6 gap-y-5 md:grid-cols-2">
                <div class="md:col-span-2">
                    <dt class="text-sm text-gray-500">Description</dt>
                    <dd class="mt-1 text-gray-900">{{ $course->description ?: 'No description' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Fee</dt>
                    <dd class="mt-1 text-xl font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Duration</dt>
                    <dd class="mt-1 text-xl font-semibold text-gray-900">{{ $course->duration }} weeks</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Difficulty</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $course->difficulty }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-gray-500">Status</dt>
                    <dd class="mt-1">
                        <span class="{{ $course->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-700' }} inline-flex rounded-full px-2.5 py-0.5 text-xs font-medium">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </dd>
                </div>
                <div class="md:col-span-2 border-t border-gray-200 pt-5">
                    <dt class="text-sm text-gray-500">Owner</dt>
                    <dd class="mt-1 font-medium text-gray-900">{{ $course->user->name }} <span class="text-sm font-normal text-gray-500">(user ID {{ $course->user_id }})</span></dd>
                </div>
            </dl>
        </div>
    </div>
</x-layouts.app>
