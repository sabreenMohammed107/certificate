@extends('layouts.admin')

@section('title', 'New course')

@section('content')
  <form method="POST" action="{{ route('admin.courses.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.courses.partials.form')
  </form>
@endsection
