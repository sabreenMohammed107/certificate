{{-- Frontend footer --}}
<footer class="border-t border-gray-200 bg-white">
  <div class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-2 px-5 py-5 text-sm text-gray-500 sm:flex-row">
    <p>&copy; {{ now()->year }} {{ config('academy.name') }}. All rights reserved.</p>
    <a href="{{ route('certificates.search') }}" class="transition duration-300 hover:text-crimson">Verify a certificate</a>
  </div>
</footer>
