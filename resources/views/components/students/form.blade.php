@props(['student'])

<x-form-input name="name" label="Name" :value="$student->name" />

<x-form-input name="email" label="Email" type="email" :value="$student->email" />

{{-- One column on mobile, two side by side from md up --}}
<div class="grid grid-cols-1 gap-5 md:grid-cols-2">
    <x-form-input name="phone" label="Phone" :value="$student->phone" />

    <x-form-input name="date_of_birth" label="Date of Birth" type="date"
                  :value="$student->date_of_birth?->format('Y-m-d')" />
</div>

<x-form-textarea name="address" label="Address" :value="$student->address" />
