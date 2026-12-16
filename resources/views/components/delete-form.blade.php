@props(['action'])

<form action="{{ $action }}" method="POST" class="inline-form inline"
      onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <x-button type="submit" variant="danger" size="sm">Delete</x-button>
</form>
