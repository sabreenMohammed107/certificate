<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
  @include('layouts.partials.head')
  <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}" />
  @stack('styles')
</head>

<body class="bg-grid flex min-h-screen flex-col font-sans text-ink antialiased">
  @hasSection('header')
    @yield('header')
  @else
    @include('layouts.partials.header')
  @endif

  <main class="@yield('main-class', 'mx-auto w-full max-w-5xl flex-1 space-y-6 px-5 py-8 sm:py-10')">
    @yield('content')
  </main>

  @hasSection('footer')
    @yield('footer')
  @else
    @include('layouts.partials.footer')
  @endif

  @stack('scripts')
</body>
</html>
