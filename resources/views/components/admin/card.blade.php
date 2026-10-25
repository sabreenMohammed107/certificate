{{-- White panel used throughout the admin panel. --}}
@props(['title' => null])

<section {{ $attributes->merge(['class' => 'rounded-2xl border border-gray-200 bg-white p-6 shadow-sm']) }}>
  @if ($title)
    <h2 class="mb-5 font-serif text-lg font-semibold">{{ $title }}</h2>
  @endif
  {{ $slot }}
</section>
