{{-- Interview report, generated from the stored interview result when no PDF was uploaded. --}}
@extends('pdf.layout')

@section('content')
  @include('pdf.partials.student')

  <div class="card">
    <h2>Interview result</h2>
    @if ($report->interview_grade || $report->interview_score !== null)
      <div class="result" style="background: {{ $report->interview_grade?->hexColor() ?? '#64748b' }}">
        {{ collect([$report->interview_grade?->label(), $report->interview_score !== null ? $report->interview_score.'%' : null])->filter()->join(' · ') }}
      </div>
    @endif

    @if ($report->interviewer_name)
      <div style="margin-top: 14px">
        <div class="label">Interviewer</div>
        <div style="margin-top: 3px"><strong>{{ $report->interviewer_name }}</strong>@if ($report->interviewer_title)<span class="muted"> · {{ $report->interviewer_title }}</span>@endif</div>
      </div>
    @endif

    @if ($report->youtube_watch_url)
      <div style="margin-top: 14px">
        <div class="label">Interview recording</div>
        <div style="margin-top: 3px"><a class="crimson" href="{{ $report->youtube_watch_url }}">{{ $report->youtube_watch_url }}</a></div>
      </div>
    @endif
  </div>

  @if (filled($report->interview_note))
    <div class="card">
      <h2>Interviewer evaluation</h2>
      <div class="quote">{!! nl2br(e($report->interview_note)) !!}</div>
    </div>
  @endif
@endsection
