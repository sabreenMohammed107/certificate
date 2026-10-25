@extends('layouts.admin')

@section('title', 'Certificates')

@section('content')
  <x-admin.card>
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <form method="GET" action="{{ route('admin.certificates.index') }}" class="flex gap-2">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search ID or student…" aria-label="Search certificates" class="field sm:w-72" />
        <button type="submit" class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium transition duration-300 hover:bg-gray-50">Search</button>
      </form>
      <a href="{{ route('admin.certificates.create') }}" class="rounded-lg bg-crimson px-3 py-2 text-center text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">New certificate</a>
    </div>

    @include('admin.certificates.partials.table')

    <div class="mt-6">{{ $certificates->links() }}</div>
  </x-admin.card>
@endsection
