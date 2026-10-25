@extends('layouts.admin')

@section('title', 'New certificate')

@section('content')
  <form method="POST" action="{{ route('admin.certificates.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.certificates.partials.form')
  </form>
@endsection
