{{-- Admin top navbar --}}
<header class="sticky top-0 z-10 flex h-16 items-center justify-between gap-4 border-b border-gray-200 bg-white px-5">
  <div class="flex items-center gap-3">
    <button type="button" data-sidebar-toggle aria-label="Toggle navigation" class="grid h-9 w-9 place-items-center rounded-lg border border-gray-300 lg:hidden">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
    </button>
    <h1 class="font-serif text-xl font-semibold">@yield('title', 'Dashboard')</h1>
  </div>

  <div class="flex items-center gap-4 text-sm">
    <span class="hidden text-gray-500 sm:inline">{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('admin.logout') }}">
      @csrf
      <button type="submit" class="rounded-lg border border-gray-300 px-3 py-2 font-medium transition duration-300 hover:bg-gray-50">Log out</button>
    </form>
  </div>
</header>
