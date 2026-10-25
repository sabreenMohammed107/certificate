{{-- Printable A4 performance report, rendered by dompdf (tables + CSS 2.1: no flexbox/grid). --}}
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>{{ $certificate->code }} · Performance Report</title>
  <style>
    @page { margin: 36px 42px 70px; }
    * { box-sizing: border-box; }
    body { font-family: "DejaVu Sans", sans-serif; font-size: 10.5px; color: #1f2328; line-height: 1.45; margin: 0; }
    h1, h2 { font-family: "DejaVu Serif", serif; font-weight: bold; margin: 0; }
    table { width: 100%; border-collapse: collapse; }
    td { vertical-align: top; padding: 0; }

    .muted { color: #6b7280; }
    .label { font-size: 8.5px; text-transform: uppercase; letter-spacing: 0.8px; color: #6b7280; }
    .crimson { color: #b91c1c; }

    .header td { vertical-align: middle; }
    .rule { height: 3px; background: #b91c1c; margin: 14px 0 22px; }

    .badge { display: inline-block; padding: 3px 10px; border-radius: 10px; font-size: 9px; font-weight: bold; }
    .badge-ok { background: #ecfdf5; color: #047857; }
    .badge-revoked { background: #fef2f2; color: #b91c1c; }

    .card { border: 1px solid #e5e7eb; border-radius: 10px; padding: 16px 18px; margin-bottom: 14px; }
    .card h2 { font-size: 14px; margin-bottom: 12px; }

    .facts td { width: 25%; padding-right: 10px; }
    .facts .value { font-size: 12px; font-weight: bold; margin-top: 3px; }

    .avatar { width: 54px; height: 54px; border-radius: 27px; }
    .initials { width: 54px; height: 54px; border-radius: 27px; background: #b91c1c; color: #fff; font-size: 18px; font-weight: bold; text-align: center; line-height: 54px; }
    .contact td { padding: 3px 0; }
    .contact td.key { width: 70px; color: #6b7280; }

    .bar-row td { padding: 5px 0; vertical-align: middle; }
    .bar-label { width: 150px; }
    .bar-value { width: 42px; text-align: right; font-weight: bold; }
    .bar-track { height: 7px; background: #f3f4f6; border-radius: 4px; }
    .bar-fill { height: 7px; background: #b91c1c; border-radius: 4px; }

    .scores { margin-top: 12px; }
    .scores td { padding: 0 4px; }
    .score { border-radius: 8px; background: #f9fafb; padding: 10px 6px; text-align: center; }
    .score .num { font-size: 17px; font-weight: bold; margin-top: 2px; }
    .score-grade { color: #fff; }
    .score-grade .label { color: #fff; }

    .quote { border-left: 3px solid #b91c1c; padding: 2px 0 2px 12px; font-size: 11px; color: #374151; }

    .footer { position: fixed; bottom: -48px; left: 0; right: 0; border-top: 1px solid #e5e7eb; padding-top: 8px; font-size: 8.5px; color: #6b7280; }
    .footer td { vertical-align: middle; }
  </style>
</head>
<body>

  <div class="footer">
    <table>
      <tr>
        <td>Verify online: <span class="crimson">{{ route('certificates.show', $certificate->code) }}</span></td>
        <td style="text-align: right">{{ config('academy.name') }} · Generated {{ now()->format('d M Y, H:i') }}</td>
      </tr>
    </table>
  </div>

  {{-- Header --}}
  <table class="header">
    <tr>
      <td><img src="{{ $logoPath }}" alt="{{ config('academy.name') }}" style="height: 42px" /></td>
      <td style="text-align: right">
        <div class="label crimson" style="font-weight: bold">Performance Report</div>
        <div class="muted" style="margin-top: 2px">Certificate {{ $certificate->code }}</div>
      </td>
    </tr>
  </table>
  <div class="rule"></div>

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
      $cardCount = $examScores->count() + ($grade ? 1 : 0);
    @endphp
    <div class="card">
      <h2>Performance</h2>

      <table>
        @foreach ($report::PROGRESS_METRICS as $field => $label)
          @isset($report->{$field})
            <tr class="bar-row">
              <td class="bar-label">{{ $label }}</td>
              <td>
                <div class="bar-track"><div class="bar-fill" style="width: {{ $report->{$field} }}%"></div></div>
              </td>
              <td class="bar-value">{{ $report->{$field} }}%</td>
            </tr>
          @endisset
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
            @if ($grade)
              <td style="width: {{ 100 / $cardCount }}%">
                <div class="score score-grade" style="background: {{ $grade->hexColor() }}">
                  <div class="label">Interview</div>
                  <div class="num">@if ($grade === \App\Enums\InterviewGrade::Perfect)★ @endif{{ $grade->label() }}</div>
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

</body>
</html>
