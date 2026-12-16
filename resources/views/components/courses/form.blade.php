@props(['course'])

<x-form-input name="name" label="Name" :value="$course->name" />

<x-form-textarea name="description" label="Description" :value="$course->description" />

{{-- One column on mobile, two side by side from md up --}}
<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <x-form-input name="duration" label="Duration (weeks)" type="number" min="1"
                  :value="$course->duration" />

    <x-form-input name="fee" label="Fee" type="number" step="0.01" min="0"
                  :value="$course->fee" />
</div>

<x-form-select name="difficulty" label="Difficulty" :value="$course->difficulty"
               :options="['Easy' => 'Easy', 'Medium' => 'Medium', 'Hard' => 'Hard']" />

<div class="flex items-center gap-2">
    <input type="hidden" name="is_active" value="0">
    <input type="checkbox" id="is_active" name="is_active" value="1"
           class="h-4 w-4 rounded border-gray-300 accent-blue-600"
           @checked(old('is_active', $course->is_active))>
    <label for="is_active" class="text-sm font-medium text-gray-700">Active</label>
</div>
