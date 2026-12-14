{{-- Converted from des-html/certificate-standalone.html and des-html/certificate-standalone_3.html --}}
@extends('layouts.app')

@section('title', $student->full_name.' · '.$certificate->course->title)

@section('header-actions')
  @unless ($certificate->isRevoked())
    <a href="{{ route('certificates.report.pdf', $certificate->code) }}" class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium transition duration-300 hover:bg-gray-50">
      <span class="hidden sm:inline">Performance </span>Report
    </a>
    @if ($certificate->certificate_path)
      <a href="{{ route('certificates.pdf', $certificate->code) }}" class="rounded-lg bg-crimson px-3 py-2 text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">
        <span class="hidden sm:inline">Download </span>Certificate
      </a>
    @endif
  @endunless
@endsection

@section('content')
  @include('frontend.certificates.partials.course')

  @php($hasPerformance = (bool) $report?->hasScores())

  <div class="grid gap-6 lg:grid-cols-3">
    @include('frontend.certificates.partials.profile')

    @if ($hasPerformance)
      @include('frontend.certificates.partials.performance')
    @endif
  </div>

  @if ($report?->hasInterview())
    @include('frontend.certificates.partials.interview')
  @endif

  @if ($nextCourses->isNotEmpty())
    @include('frontend.certificates.partials.next-courses')
  @endif
@endsection
