{{-- Inline delete form with a confirmation prompt (handled by admin-assets/js/admin.js). --}}
@props(['action', 'confirm' => 'Delete this record? This cannot be undone.'])

<form method="POST" action="{{ $action }}" data-confirm="{{ $confirm }}" class="inline">
  @csrf
  @method('DELETE')
  <button type="submit" {{ $attributes->merge(['class' => 'font-medium text-red-600 transition duration-300 hover:text-red-800']) }}>{{ $slot->isEmpty() ? 'Delete' : $slot }}</button>
</form>
