{{-- Search page header (from senior-academy-single.html, view 1) --}}
<header class="border-b border-gray-200 bg-white">
  <div class="mx-auto flex max-w-5xl items-center justify-between px-5 py-4">
    <a href="{{ route('certificates.search') }}">
      <img src="{{ asset('assets/images/logo.png') }}" alt="{{ config('academy.name') }}" class="h-10 w-auto" />
    </a>
    <div class="flex items-center gap-4">
      <a href="{{ route('courses.index') }}" class="text-sm font-medium text-gray-600 transition duration-300 hover:text-crimson">Courses</a>
      <span class="rounded-full bg-red-50 px-3 py-1 text-xs font-medium text-crimson-deep">Official registry</span>
    </div>
  </div>
</header>
