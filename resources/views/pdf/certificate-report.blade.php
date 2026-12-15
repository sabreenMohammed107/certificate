{{-- Printable A4 performance report. --}}
@extends('pdf.layout', ['title' => 'Performance Report'])

@section('content')
  {{-- Course & credential --}}
  <div class="card">
    @if ($certificate->isRevoked())
      <span class="badge badge-revoked">REVOKED ON {{ strtoupper($certificate->revoked_at->format('d M Y')) }}</span>
    @else
      <span class="badge badge-ok">✓ VERIFIED</span>
    @endif
    <h1 style="font-size: 22px; margin: 10px 0 14px">{{ $certificate->course->title }}</h1>
    <table class="facts">
      <tr>
        <td><div class="label">Certificate ID</div><div class="value">{{ $certificate->code }}</div></td>
        <td><div class="label">Cycle no.</div><div class="value">{{ $certificate->cycle_number }}</div></td>
        <td><div class="label">Issue date</div><div class="value">{{ $certificate->issued_on->format('d M Y') }}</div></td>
        <td>
          <div class="label">Course start</div>
          <div class="value">{{ $certificate->course->starts_on?->format('d M Y') ?? '—' }}</div>
        </td>
      </tr>
    </table>
  </div>

  {{-- Student --}}
  <div class="card">
    <h2>Student</h2>
    <table>
      <tr>
        <td style="width: 70px">
          @if ($avatarPath)
            <img src="{{ $avatarPath }}" alt="" class="avatar" />
          @else
            <div class="initials">{{ $student->initials }}</div>
          @endif
        </td>
        <td>
          <div style="font-size: 15px; font-weight: bold; margin-bottom: 6px">{{ $student->full_name }}</div>
          <table class="contact">
            @if ($student->email)
              <tr><td class="key">Email</td><td>{{ $student->email }}</td></tr>
            @endif
            @if ($student->phone)
              <tr><td class="key">Phone</td><td>{{ $student->phone }}</td></tr>
            @endif
            @if ($student->linkedin_url)
              <tr><td class="key">LinkedIn</td><td>{{ $student->linkedin_url }}</td></tr>
            @endif
            @if ($student->github_url)
              <tr><td class="key">GitHub</td><td>{{ $student->github_url }}</td></tr>
            @endif
          </table>
        </td>
      </tr>
    </table>
  </div>

  {{-- Performance --}}
  @if ($report?->hasScores())
    @php
      $examScores = collect($report::EXAM_METRICS)->filter(fn (string $label, string $field): bool => $report->{$field} !== null);
      $grade = $report->interview_grade;
      $score = $report->interview_score;
      $hasInterviewCard = $grade || $score !== null;
      $cardCount = $examScores->count() + ($hasInterviewCard ? 1 : 0);
    @endphp
    <div class="card">
      <h2>Performance</h2>

      <table>
        @foreach ($report->progressBars() as ['label' => $label, 'percentage' => $percentage, 'grade' => $barGrade])
          <tr class="bar-row">
            <td class="bar-label">{{ $label }}</td>
            <td>
              <div class="bar-track"><div class="bar-fill" style="width: {{ $percentage }}%{{ $barGrade ? "; background: {$barGrade->hexColor()}" : '' }}"></div></div>
            </td>
            <td class="bar-value">{{ $barGrade ? "{$barGrade->label()} ({$percentage}%)" : "{$percentage}%" }}</td>
          </tr>
        @endforeach
      </table>

      @if ($cardCount > 0)
        <table class="scores">
          <tr>
            @foreach ($examScores as $field => $label)
              <td style="width: {{ 100 / $cardCount }}%">
                <div class="score"><div class="label">{{ $label }}</div><div class="num">{{ $report->{$field} }}%</div></div>
              </td>
            @endforeach
            @if ($hasInterviewCard)
              <td style="width: {{ 100 / $cardCount }}%">
                <div class="score score-grade" style="background: {{ $grade?->hexColor() ?? '#64748b' }}">
                  <div class="label">Interview</div>
                  <div class="num">@if ($grade === \App\Enums\InterviewGrade::Perfect)★ @endif{{ $grade?->label() }} @if ($score !== null){{ $grade ? "({$score}%)" : "{$score}%" }}@endif</div>
                </div>
              </td>
            @endif
          </tr>
        </table>
      @endif
    </div>
  @endif

  {{-- Interview --}}
  @if (filled($report?->interview_note))
    <div class="card">
      <h2>Interview</h2>
      <div class="quote">“{{ $report->interview_note }}”</div>
      @if ($report->interviewer_name)
        <div style="margin-top: 10px">
          <strong>{{ $report->interviewer_name }}</strong>
          @if ($report->interviewer_title)
            <span class="muted"> · {{ $report->interviewer_title }}</span>
          @endif
        </div>
      @endif
    </div>
  @endif
@endsection
