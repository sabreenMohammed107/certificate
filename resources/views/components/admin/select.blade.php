{{-- Labelled admin select. `options` maps value => label; `name` uses dot notation (e.g. report.interview_grade). --}}
@props(['name', 'label', 'options', 'value' => null, 'placeholder' => 'Select…'])

@php
  $id = str_replace('.', '_', $name);
  $inputName = preg_replace('/\.([^.]+)/', '[$1]', $name);
  $selected = (string) old($name, $value);
@endphp

<div>
  <label for="{{ $id }}" class="mb-1.5 block text-sm font-medium text-gray-700">{{ $label }}</label>
  <select id="{{ $id }}" name="{{ $inputName }}" @if ($errors->has($name)) aria-invalid="true" @endif {{ $attributes->merge(['class' => 'field']) }}>
    <option value="">{{ $placeholder }}</option>
    @foreach ($options as $optionValue => $optionLabel)
      <option value="{{ $optionValue }}" @selected($selected === (string) $optionValue)>{{ $optionLabel }}</option>
    @endforeach
  </select>
  @error($name)
    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
  @enderror
</div>
