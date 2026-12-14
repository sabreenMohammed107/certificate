{{-- Certificate form fields, shared by create and edit --}}
@php($report = $certificate->report)

<div class="grid gap-6 lg:grid-cols-3">
  <div class="space-y-6 lg:col-span-2">
    <x-admin.card title="Certificate">
      <div class="grid gap-4 sm:grid-cols-2">
        <x-admin.input name="code" label="Certificate ID" :value="$certificate->code" required maxlength="32" placeholder="XXX-XXX-XXX" class="uppercase" />
        <x-admin.input name="issued_on" label="Issue date" type="date" :value="$certificate->issued_on?->format('Y-m-d')" required />
        <x-admin.select name="student_id" label="Student" :options="$students" :value="$certificate->student_id" required />
        <x-admin.select name="course_id" label="Course" :options="$courses" :value="$certificate->course_id" required />
        <x-admin.input name="cycle_number" label="Cycle no." type="number" min="1" :value="$certificate->cycle_number" required />
      </div>
      <div class="mt-4">
        <x-admin.checkbox name="is_revoked" label="Revoked" :checked="$certificate->isRevoked()" hint="Revoked certificates show a red badge and their downloads are disabled." />
      </div>
    </x-admin.card>

    <x-admin.card title="Performance">
      <div class="grid gap-4 sm:grid-cols-3">
        @foreach (\App\Models\PerformanceReport::PROGRESS_METRICS + \App\Models\PerformanceReport::EXAM_METRICS as $field => $label)
          <x-admin.input :name="'report.'.$field" :label="$label.' (%)'" type="number" min="0" max="100" :value="$report?->{$field}" />
        @endforeach
        <x-admin.select name="report.interview_grade" label="Interview grade" :options="\App\Enums\InterviewGrade::options()" :value="$report?->interview_grade?->value" placeholder="— No grade —" />
        <x-admin.input name="report.interview_score" label="Interview score (%)" type="number" min="0" max="100" :value="$report?->interview_score" />
      </div>
    </x-admin.card>

    <x-admin.card title="Interview">
      <div class="grid gap-4 sm:grid-cols-2">
        <div class="sm:col-span-2">
          <x-admin.input name="report.interview_note" label="Interviewer evaluation / notes" type="textarea" :value="$report?->interview_note"
                         hint="Shown on the certificate page and in the interview report. Write it in English: PDFs cannot render Arabic text correctly." />
        </div>
        <x-admin.input name="report.interviewer_name" label="Interviewer name" :value="$report?->interviewer_name" />
        <x-admin.input name="report.interviewer_title" label="Interviewer title" :value="$report?->interviewer_title" />
        <div>
          <x-admin.input name="report.interview_video_url" label="YouTube video link" type="url" :value="$report?->interview_video_url"
                         placeholder="https://www.youtube.com/watch?v=…"
                         hint="Paste any YouTube link: watch, youtu.be, shorts or embed." />
          @if ($report?->youtube_id)
            <a href="{{ $report->youtube_watch_url }}" target="_blank" rel="noopener"
               class="mt-2 flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 p-2 text-sm font-medium text-crimson transition duration-300 hover:border-crimson hover:bg-red-50">
              <img src="https://i.ytimg.com/vi/{{ $report->youtube_id }}/default.jpg" alt="" class="h-10 w-14 shrink-0 rounded-md object-cover" />
              <span>Watch on YouTube ↗</span>
            </a>
          @endif
        </div>
        <x-admin.input name="interview_poster" label="Video cover image (optional)" type="file" accept="image/*" preview
                       :current="$report?->interview_poster_path ? $report->interview_poster_url : null"
                       :hint="$report?->interview_poster_path ? 'Choose a file to replace it (max 20 MB).' : 'Defaults to the YouTube thumbnail.'" />
      </div>
    </x-admin.card>
  </div>

  <div class="space-y-6">
    <x-admin.card title="Documents">
      <div class="space-y-4">
        <x-admin.input name="certificate_file" label="Certificate PDF" type="file" accept="application/pdf"
                       :current="$certificate->certificate_path ? route('admin.certificates.pdf', $certificate) : null"
                       :hint="$certificate->certificate_path ? 'Choose a file to replace it (PDF, max 20 MB).' : 'PDF, max 20 MB.'" />

        @foreach (['mid-exam' => 'Mid exam report', 'final-exam' => 'Final exam report', 'interview' => 'Interview report'] as $document => $label)
          <x-admin.input :name="str_replace('-', '_', $document).'_report_file'" :label="$label" type="file"
                         :accept="$document === 'interview' ? 'application/pdf' : 'application/pdf,text/plain'"
                         :current="$certificate->exists && $report?->hasReportFor($document) ? route('admin.certificates.reports.show', [$certificate, $document]) : null"
                         :hint="$document === 'interview' ? 'PDF, max 20 MB. Generated from the interview data when no file is uploaded.' : 'PDF, or the exam\'s .txt report (converted to PDF automatically). Max 20 MB.'" />
        @endforeach

        <div>
          <p class="mb-1.5 text-sm font-medium text-gray-700">Performance report</p>
          @if ($certificate->exists)
            <a href="{{ route('admin.certificates.report', $certificate) }}" target="_blank" rel="noopener"
               class="flex items-center gap-3 rounded-lg border border-gray-200 bg-gray-50 p-2 text-sm font-medium text-crimson transition duration-300 hover:border-crimson hover:bg-red-50">
              <span class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-white text-[10px] font-bold text-crimson ring-1 ring-red-200">PDF</span>
              <span>Preview report ↗</span>
            </a>
          @endif
          <p class="mt-1 text-xs text-gray-500">Generated automatically from the student, course and performance data. Save first to include your latest changes.</p>
        </div>
      </div>
    </x-admin.card>

    <div class="flex gap-2">
      <button type="submit" class="flex-1 rounded-xl bg-crimson py-2.5 text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">Save certificate</button>
      <a href="{{ route('admin.certificates.index') }}" class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium transition duration-300 hover:bg-gray-50">Cancel</a>
    </div>

    @if ($certificate->exists)
      <a href="{{ route('certificates.show', $certificate->code) }}" target="_blank" class="block text-center text-sm text-gray-500 hover:text-crimson">Open public page ↗</a>
    @endif
  </div>
</div>
