{{-- Admin sidebar: fixed on desktop, slide-in drawer on mobile (toggled by admin.js) --}}
@php
  $links = [
      ['route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'label' => 'Dashboard', 'icon' => 'M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10'],
      ['route' => 'admin.certificates.index', 'active' => 'admin.certificates.*', 'label' => 'Certificates', 'icon' => 'M12 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-3 2-1 5 4-2 4 2-1-5'],
      ['route' => 'admin.students.index', 'active' => 'admin.students.*', 'label' => 'Students', 'icon' => 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm13 10v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8'],
      ['route' => 'admin.courses.index', 'active' => 'admin.courses.*', 'label' => 'Courses', 'icon' => 'M4 19.5A2.5 2.5 0 0 1 6.5 17H20V3H6.5A2.5 2.5 0 0 0 4 5.5v14zM20 17v4H6.5A2.5 2.5 0 0 1 4 18.5'],
  ];
@endphp

<div id="adminSidebarBackdrop" class="fixed inset-0 z-20 hidden bg-black/30 lg:hidden"></div>

<aside id="adminSidebar" class="fixed inset-y-0 left-0 z-30 flex w-64 -translate-x-full flex-col border-r border-gray-200 bg-white transition-transform duration-300 lg:translate-x-0">
  <div class="flex h-16 items-center border-b border-gray-200 px-5">
    <a href="{{ route('admin.dashboard') }}">
      <img src="{{ asset('assets/images/logo.png') }}" alt="{{ config('academy.name') }}" class="h-8 w-auto" />
    </a>
  </div>

  <nav class="flex-1 space-y-1 p-3 text-sm">
    @foreach ($links as $link)
      <a href="{{ route($link['route']) }}"
         @if (request()->routeIs($link['active'])) aria-current="page" @endif
         class="sidebar-link flex items-center gap-3 rounded-lg px-3 py-2.5 text-gray-600 transition duration-300 hover:bg-gray-50 hover:text-ink">
        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $link['icon'] }}"/></svg>
        {{ $link['label'] }}
      </a>
    @endforeach
  </nav>

  <div class="border-t border-gray-200 p-3">
    <a href="{{ route('certificates.search') }}" target="_blank" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-500 transition duration-300 hover:bg-gray-50 hover:text-ink">
      <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6M15 3h6v6M10 14 21 3"/></svg>
      View public site
    </a>
  </div>
</aside>
