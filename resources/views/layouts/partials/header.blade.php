{{-- Frontend header. Pages add buttons on the right through @section('header-actions'). --}}
<header class="sticky top-0 z-10 border-b border-gray-200 bg-white">
  <div class="mx-auto flex max-w-5xl items-center justify-between gap-3 px-5 py-3">
    <div class="flex items-center gap-4">
      <a href="{{ route('certificates.search') }}">
        <img src="{{ asset('assets/images/logo.png') }}" alt="{{ config('academy.name') }}" class="h-9 w-auto" />
      </a>
      @unless (request()->routeIs('certificates.search'))
        <a href="{{ route('certificates.search') }}" class="hidden text-sm text-gray-500 transition duration-300 hover:text-ink sm:block">← Back to search</a>
      @endunless
    </div>

    @hasSection('header-actions')
      <div class="flex gap-2">
        @yield('header-actions')
      </div>
    @endif
  </div>
</header>
