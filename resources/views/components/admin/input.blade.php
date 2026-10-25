{{-- Labelled admin form control. `name` uses dot notation (e.g. report.attendance); type may be "textarea".
     File inputs accept `current` (URL of the uploaded file) and `preview` (show it as an image thumbnail). --}}
@props(['name', 'label', 'type' => 'text', 'value' => null, 'hint' => null, 'current' => null, 'preview' => false])

@php
  $id = str_replace('.', '_', $name);
  $inputName = preg_replace('/\.([^.]+)/', '[$1]', $name);
  $invalid = $errors->has($name);
@endphp

<div>
  <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-gray-700">{{ $label }}</label>

  @if ($type === 'file' && $current)
    <a href="{{ $current }}" target="_blank" rel="noopener"
       class="mb-2 flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 p-2 text-sm font-medium text-crimson transition duration-300 hover:border-crimson hover:bg-red-50">
      @if ($preview)
        <img src="{{ $current }}" alt="" class="h-10 w-10 shrink-0 rounded-md object-cover" />
      @else
        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-white text-[10px] font-bold text-crimson ring-1 ring-red-200">PDF</span>
      @endif
      <span>View current file ↗</span>
    </a>
  @endif

  @if ($type === 'textarea')
    <textarea id="{{ $id }}" name="{{ $inputName }}" rows="4" @if ($invalid) aria-invalid="true" @endif {{ $attributes->merge(['class' => 'field']) }}>{{ old($name, $value) }}</textarea>
  @elseif ($type === 'file')
    <input id="{{ $id }}" name="{{ $inputName }}" type="file" @if ($invalid) aria-invalid="true" @endif {{ $attributes->merge(['class' => 'field']) }} />
  @else
    <input id="{{ $id }}" name="{{ $inputName }}" type="{{ $type }}" value="{{ old($name, $value) }}" @if ($invalid) aria-invalid="true" @endif {{ $attributes->merge(['class' => 'field']) }} />
  @endif

  @if ($hint)
    <p class="mt-1 text-xs text-gray-500">{{ $hint }}</p>
  @endif
  @error($name)
    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
  @enderror
</div>
