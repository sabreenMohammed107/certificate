@extends('layouts.admin')

@section('title', 'Edit '.$certificate->code)

@section('content')
  <form method="POST" action="{{ route('admin.certificates.update', $certificate) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.certificates.partials.form')
  </form>
@endsection
