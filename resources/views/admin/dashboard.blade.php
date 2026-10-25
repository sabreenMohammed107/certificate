@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
  <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
    @foreach ($stats as $label => $value)
      <x-admin.card class="!p-5">
        <p class="text-sm text-gray-500">{{ $label }}</p>
        <p class="mt-1 text-3xl font-semibold">{{ number_format($value) }}</p>
      </x-admin.card>
    @endforeach
  </div>

  <x-admin.card class="mt-6">
    <div class="mb-5 flex items-center justify-between gap-4">
      <h2 class="font-serif text-lg font-semibold">Latest certificates</h2>
      <a href="{{ route('admin.certificates.create') }}" class="rounded-lg bg-crimson px-3 py-2 text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">New certificate</a>
    </div>

    @include('admin.certificates.partials.table', ['certificates' => $latestCertificates])
  </x-admin.card>
@endsection
