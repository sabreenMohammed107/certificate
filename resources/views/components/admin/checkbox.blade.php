{{-- Admin checkbox that always submits a value (0 when unchecked). --}}
@props(['name', 'label', 'checked' => false, 'hint' => null])

<div>
  <input type="hidden" name="{{ $name }}" value="0" />
  <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $checked)) class="h-4 w-4 rounded border-gray-300 accent-crimson" />
    {{ $label }}
  </label>
  @if ($hint)
    <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
  @endif
</div>
