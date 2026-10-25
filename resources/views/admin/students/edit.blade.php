@extends('layouts.admin')

@section('title', 'Edit '.$student->full_name)

@section('content')
  <form method="POST" action="{{ route('admin.students.update', $student) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.students.partials.form')
  </form>
@endsection
