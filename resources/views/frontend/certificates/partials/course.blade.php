{{-- Course & credential --}}
<section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
  @if ($certificate->isRevoked())
    <span class="inline-block rounded-full bg-red-50 px-3 py-1 text-xs font-semibold text-red-700">✕ Revoked on {{ $certificate->revoked_at->format('d M Y') }}</span>
  @else
    <span class="inline-block rounded-full bg-green-50 px-3 py-1 text-xs font-semibold text-green-700">✓ Verified</span>
  @endif

  <h1 class="mt-4 font-serif text-3xl font-semibold sm:text-4xl">{{ $certificate->course->title }}</h1>

  <dl class="mt-6 grid grid-cols-2 gap-4 border-t border-gray-100 pt-6 sm:grid-cols-3">
    <div><dt class="text-sm text-gray-500">Cycle no.</dt><dd class="mt-1 font-semibold">{{ $certificate->cycle_number }}</dd></div>
    <div><dt class="text-sm text-gray-500">Issue date</dt><dd class="mt-1 font-semibold">{{ $certificate->issued_on->format('d M Y') }}</dd></div>
    <div><dt class="text-sm text-gray-500">Certificate ID</dt><dd class="mt-1 font-semibold">{{ $certificate->code }}</dd></div>
  </dl>
</section>
