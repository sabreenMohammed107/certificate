@extends('layouts.admin')

@section('title', 'New student')

@section('content')
  <form method="POST" action="{{ route('admin.students.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.students.partials.form')
  </form>
@endsection
