{{-- Converted from senior-academy-single.html (view 1: search) --}}
@extends('layouts.app')

@section('title', 'Certificate Verification')

@section('header')
  @include('layouts.partials.search-header')
@endsection

@section('main-class', 'flex flex-1 items-center')

@section('content')
  <section class="mx-auto w-full max-w-2xl px-5 py-16 text-center">
    <h1 class="font-serif text-4xl font-semibold leading-tight sm:text-5xl">Verify your certificate</h1>
    <p class="mt-4 text-gray-500">Enter your certificate ID to view and download it.</p>

    <form id="verifyForm" method="GET" action="{{ route('certificates.search') }}" class="mt-10 flex flex-col gap-3 sm:flex-row" novalidate>
      <input id="certId" name="code" type="text" autocomplete="off" maxlength="32" placeholder="Enter Certificate ID" aria-label="Certificate ID"
             value="{{ Str::limit($code ?? '', 32, '') }}"
             class="flex-1 rounded-xl border border-gray-300 bg-white px-4 py-3.5 text-base uppercase transition duration-300 placeholder:normal-case placeholder:text-gray-400 focus:border-crimson focus:outline-none focus:ring-2 focus:ring-red-100" />
      <button id="verifyBtn" type="submit"
              class="rounded-xl bg-crimson px-6 py-3.5 font-semibold text-white transition duration-300 hover:bg-crimson-deep disabled:opacity-70">
        Search &amp; Verify
      </button>
    </form>
    <p class="mt-3 text-left text-sm text-gray-400">e.g. XXX-XXX-XXX</p>

    <div class="mt-6 text-left" aria-live="polite">
      @if (($status ?? null) === 'notfound')
        <p class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800">
          Certificate ID not found. Please verify the code and try again.
        </p>
      @endif
    </div>
  </section>
@endsection

@section('footer')
  @include('layouts.partials.trust-footer')
@endsection

@push('scripts')
  <script src="{{ asset('assets/js/verify-form.js') }}"></script>
@endpush
