@extends('layouts.admin')

@section('title', 'Edit '.$course->title)

@section('content')
  <form method="POST" action="{{ route('admin.courses.update', $course) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.courses.partials.form')
  </form>
@endsection
