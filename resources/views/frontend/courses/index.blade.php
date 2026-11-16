@extends('layouts.app')

@section('title', 'Courses')

@section('header')
  @include('layouts.partials.search-header')
@endsection

@section('content')
  <section>
    <h1 class="font-serif text-4xl font-semibold leading-tight">Our courses</h1>
    <p class="mt-3 text-gray-500">Courses open for enrollment at {{ config('academy.name') }}: start dates, syllabus and how to join.</p>
  </section>

  @if ($courses->isEmpty())
    <p class="rounded-xl border border-gray-200 bg-white px-4 py-6 text-center text-gray-500">No courses are open for enrollment right now.</p>
  @else
    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
      @foreach ($courses as $course)
        @include('frontend.courses.partials.card')
      @endforeach
    </div>
  @endif
@endsection

@section('footer')
  @include('layouts.partials.trust-footer')
@endsection
