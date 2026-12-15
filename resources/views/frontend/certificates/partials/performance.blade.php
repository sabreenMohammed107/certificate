{{-- Performance report --}}
@php
  $examScores = collect($report::EXAM_METRICS)->filter(fn (string $label, string $field): bool => $report->{$field} !== null);
  $grade = $report->interview_grade;
  $score = $report->interview_score;
  $hasInterviewCard = $grade || $score !== null;
  $cardCount = $examScores->count() + ($hasInterviewCard ? 1 : 0);
  $reportUrl = fn (string $document): ?string => ! $certificate->isRevoked() && $report->hasReportFor($document)
      ? route('certificates.reports.show', [$certificate->code, $document])
      : null;
@endphp

<section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
  <h2 class="font-serif text-2xl font-semibold">Performance</h2>

  <div class="mt-6 space-y-5">
    @foreach ($report->progressBars() as ['label' => $label, 'percentage' => $percentage, 'grade' => $barGrade])
      <div>
        <div class="flex justify-between text-sm"><span>{{ $label }}</span><span class="font-semibold">{{ $barGrade ? "{$barGrade->label()} ({$percentage}%)" : "{$percentage}%" }}</span></div>
        <div class="mt-2 h-2 rounded-full bg-gray-100"><div class="h-2 rounded-full bg-crimson" style="width: {{ $percentage }}%{{ $barGrade ? "; background: {$barGrade->hexColor()}" : '' }}"></div></div>
      </div>
    @endforeach
  </div>

  @if ($cardCount > 0)
    <div class="mt-8 grid gap-3" style="grid-template-columns: repeat({{ $cardCount }}, minmax(0, 1fr))">
      @foreach ($examScores as $field => $label)
        @php($url = $reportUrl(str_replace('_', '-', $field)))
        <{{ $url ? 'a' : 'div' }} @if ($url) href="{{ $url }}" target="_blank" rel="noopener" @endif
          @class(['block rounded-xl bg-gray-50 p-4 text-center', 'transition duration-300 hover:bg-red-50 hover:text-crimson' => $url])>
          <p class="text-xs text-gray-500">{{ $label }}</p>
          <p class="mt-1 text-2xl font-semibold">{{ $report->{$field} }}%</p>
          @if ($url)
            <p class="mt-1 text-xs font-medium text-crimson underline underline-offset-2">View report</p>
          @endif
        </{{ $url ? 'a' : 'div' }}>
      @endforeach

      @if ($hasInterviewCard)
        @php($url = $reportUrl('interview'))
        <{{ $url ? 'a' : 'div' }} @if ($url) href="{{ $url }}" target="_blank" rel="noopener" @endif
          class="relative block rounded-xl px-2 py-4 text-center sm:px-4 {{ $grade?->cardClasses() ?? 'bg-slate-500 text-white' }}">
          @if ($grade === \App\Enums\InterviewGrade::Perfect)
            <span class="grade-sparkle" style="top: 8%; left: 10%" aria-hidden="true">✦</span>
            <span class="grade-sparkle" style="top: 14%; right: 12%; animation-delay: .6s" aria-hidden="true">✦</span>
            <span class="grade-sparkle" style="bottom: 10%; left: 22%; animation-delay: 1.2s" aria-hidden="true">✦</span>
            <span class="grade-sparkle" style="bottom: 16%; right: 18%; animation-delay: .9s" aria-hidden="true">✦</span>
          @endif
          <p class="relative text-xs text-white/80">Interview Report</p>
          <p class="relative mt-1 text-sm font-semibold leading-tight sm:text-2xl">
            {{ $grade?->label() }}
            @if ($score !== null)
              <span class="whitespace-nowrap">{{ $grade ? "({$score}%)" : "{$score}%" }}</span>
            @endif
          </p>
          @if ($url)
            <p class="relative mt-1 text-xs font-medium underline underline-offset-2">View report</p>
          @endif
        </{{ $url ? 'a' : 'div' }}>
      @endif
    </div>
  @endif
</section>
