{{-- Shared <head> contents for both layouts (from des-html/certificate-standalone*.html) --}}
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<meta name="csrf-token" content="{{ csrf_token() }}" />
<title>@hasSection('title')@yield('title') · @endif{{ config('academy.name') }}</title>
<link rel="icon" href="{{ asset('favicon.ico') }}" />

<link rel="preconnect" href="https://fonts.googleapis.com" />
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Playfair+Display:wght@600&display=swap" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4.1.11"></script>
<style type="text/tailwindcss">
  @theme {
    --font-sans: "Inter", system-ui, sans-serif;
    --font-serif: "Playfair Display", Georgia, serif;
    --color-ink: #1f2328;
    --color-crimson: #b91c1c;
    --color-crimson-deep: #991b1b;
  }
</style>
