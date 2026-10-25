{{-- Trust badges footer (from senior-academy-single.html, view 1) --}}
<footer class="border-t border-gray-200 bg-white">
  <ul class="mx-auto grid max-w-5xl grid-cols-2 gap-4 px-5 py-6 text-sm text-gray-600 lg:grid-cols-4">
    @foreach (['Tamper-proof records', 'Instant verification', 'Shareable PDF', 'Secured by '.config('academy.name')] as $badge)
      <li class="flex items-center gap-2"><span class="h-2 w-2 rounded-full bg-crimson"></span>{{ $badge }}</li>
    @endforeach
  </ul>
</footer>
