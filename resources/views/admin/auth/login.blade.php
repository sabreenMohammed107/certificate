@extends('layouts.admin')

@section('title', 'Admin login')

@section('content')
  <div class="w-full max-w-sm">
    <img src="{{ asset('assets/images/logo.png') }}" alt="{{ config('academy.name') }}" class="mx-auto mb-8 h-10 w-auto" />

    <x-admin.card>
      <h1 class="font-serif text-2xl font-semibold">Admin login</h1>
      <p class="mt-1 text-sm text-gray-500">Sign in to manage certificates.</p>

      <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4">
        @csrf
        <x-admin.input name="email" label="Email" type="email" required autofocus autocomplete="username" />
        <x-admin.input name="password" label="Password" type="password" required autocomplete="current-password" />
        <x-admin.checkbox name="remember" label="Remember me" />

        <button type="submit" class="w-full rounded-xl bg-crimson py-2.5 text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">Log in</button>
      </form>
    </x-admin.card>
  </div>
@endsection
