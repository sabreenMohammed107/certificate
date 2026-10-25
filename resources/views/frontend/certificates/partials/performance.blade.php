{{-- Performance report --}}
@php
  $examScores = collect($report::EXAM_METRICS)->filter(fn (string $label, string $field): bool => $report->{$field} !== null);
  $grade = $report->interview_grade;
  $cardCount = $examScores->count() + ($grade ? 1 : 0);
@endphp

<section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm lg:col-span-2">
  <h2 class="font-serif text-2xl font-semibold">Performance</h2>

  <div class="mt-6 space-y-5">
    @foreach ($report::PROGRESS_METRICS as $field => $label)
      @isset($report->{$field})
        <div>
          <div class="flex justify-between text-sm"><span>{{ $label }}</span><span class="font-semibold">{{ $report->{$field} }}%</span></div>
          <div class="mt-2 h-2 rounded-full bg-gray-100"><div class="h-2 rounded-full bg-crimson" style="width: {{ $report->{$field} }}%"></div></div>
        </div>
      @endisset
    @endforeach
  </div>

  @if ($cardCount > 0)
    <div class="mt-8 grid gap-3" style="grid-template-columns: repeat({{ $cardCount }}, minmax(0, 1fr))">
      @foreach ($examScores as $field => $label)
        <div class="rounded-xl bg-gray-50 p-4 text-center">
          <p class="text-xs text-gray-500">{{ $label }}</p>
          <p class="mt-1 text-2xl font-semibold">{{ $report->{$field} }}%</p>
        </div>
      @endforeach

      @if ($grade)
        <div class="relative rounded-xl p-4 text-center {{ $grade->cardClasses() }}">
          @if ($grade === \App\Enums\InterviewGrade::Perfect)
            <span class="grade-sparkle" style="top: 8%; left: 10%" aria-hidden="true">✦</span>
            <span class="grade-sparkle" style="top: 14%; right: 12%; animation-delay: .6s" aria-hidden="true">✦</span>
            <span class="grade-sparkle" style="bottom: 10%; left: 22%; animation-delay: 1.2s" aria-hidden="true">✦</span>
            <span class="grade-sparkle" style="bottom: 16%; right: 18%; animation-delay: .9s" aria-hidden="true">✦</span>
          @endif
          <p class="relative text-xs text-white/80">Interview</p>
          <p class="relative mt-1 text-xl font-semibold leading-tight sm:text-2xl">{{ $grade->label() }}</p>
        </div>
      @endif
    </div>
  @endif
</section>
