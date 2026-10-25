<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  @include('layouts.partials.head')
  <meta name="robots" content="noindex" />
  <link rel="stylesheet" href="{{ asset('admin-assets/css/admin.css') }}" />
  @stack('styles')
</head>

<body class="min-h-screen bg-gray-50 font-sans text-ink antialiased">
  @auth
    @include('layouts.partials.admin-sidebar')

    <div class="lg:pl-64">
      @include('layouts.partials.admin-navbar')

      <main class="mx-auto max-w-6xl px-5 py-8">
        @include('layouts.partials.flash')
        @yield('content')
      </main>
    </div>
  @else
    {{-- Guest pages (login) render without the sidebar and navbar --}}
    <main class="grid min-h-screen place-items-center px-5 py-10">
      @yield('content')
    </main>
  @endauth

  <script src="{{ asset('admin-assets/js/admin.js') }}"></script>
  @stack('scripts')
</body>
</html>
