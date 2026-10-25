{{-- Interview --}}
<section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
  <h2 class="font-serif text-2xl font-semibold">Interview</h2>

  <div @class(['mt-6 grid gap-6', 'md:grid-cols-2' => filled($report->interview_note) && $report->youtube_id])>
    @if (filled($report->interview_note))
      <figure class="border-l-4 border-crimson pl-5">
        <blockquote class="leading-relaxed text-gray-700">“{{ $report->interview_note }}”</blockquote>
        @if ($report->interviewer_name)
          <figcaption class="mt-4 text-sm">
            <span class="font-semibold">{{ $report->interviewer_name }}</span>
            @if ($report->interviewer_title)
              <span class="block text-gray-500">{{ $report->interviewer_title }}</span>
            @endif
          </figcaption>
        @endif
      </figure>
    @endif

    @if ($report->youtube_id)
      {{-- YouTube facade: shows the cover image and loads the player only when clicked.
           Without JavaScript the link simply opens the video on YouTube. --}}
      <a href="{{ $report->youtube_watch_url }}" target="_blank" rel="noopener"
         data-youtube-embed="{{ $report->youtube_embed_url }}"
         aria-label="Play interview video"
         class="group relative block aspect-video w-full overflow-hidden rounded-xl bg-gray-900">
        <img src="{{ $report->interview_poster_url }}" alt="" loading="lazy" class="h-full w-full object-cover transition duration-300 group-hover:scale-105 group-hover:opacity-90" />
        <span class="absolute inset-0 grid place-items-center">
          <span class="grid h-14 w-20 place-items-center rounded-2xl bg-crimson text-white shadow-lg transition duration-300 group-hover:scale-110 group-hover:bg-crimson-deep">
            <svg class="ml-1 h-7 w-7" viewBox="0 0 24 24" fill="currentColor"><path d="M8 5.14v13.72a1 1 0 0 0 1.52.85l10.6-6.86a1 1 0 0 0 0-1.7L9.52 4.29A1 1 0 0 0 8 5.14z"/></svg>
          </span>
        </span>
      </a>

      @push('scripts')
        <script src="{{ asset('assets/js/youtube-embed.js') }}"></script>
      @endpush
    @endif
  </div>
</section>
