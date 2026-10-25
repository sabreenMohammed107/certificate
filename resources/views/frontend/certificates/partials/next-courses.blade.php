{{-- Next courses slider (only in des-html/certificate-standalone_3.html) --}}
<section class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm sm:p-8">
  <div class="flex items-center justify-between gap-4">
    <h2 class="font-serif text-2xl font-semibold">Next courses</h2>
    <div class="flex gap-2">
      <button type="button" id="coursesPrev" aria-label="Previous courses"
              class="grid h-10 w-10 place-items-center rounded-full border border-gray-300 transition duration-300 hover:border-crimson hover:text-crimson disabled:pointer-events-none disabled:opacity-30">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M15 18l-6-6 6-6"/></svg>
      </button>
      <button type="button" id="coursesNext" aria-label="Next courses"
              class="grid h-10 w-10 place-items-center rounded-full bg-crimson text-white transition duration-300 hover:bg-crimson-deep disabled:pointer-events-none disabled:opacity-30">
        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 18l6-6-6-6"/></svg>
      </button>
    </div>
  </div>

  {{-- Track: native scroll + snap (works with touch swipe) --}}
  <div id="coursesTrack" class="-mx-1 mt-6 flex snap-x snap-mandatory gap-5 overflow-x-auto scroll-smooth px-1 pb-2 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
    @foreach ($nextCourses as $course)
      <article class="flex w-[80%] shrink-0 snap-start flex-col rounded-xl border border-gray-200 bg-white p-5 sm:w-[calc(50%-10px)] lg:w-[calc((100%-40px)/3)]">
        @if ($course->logo_url)
          <img src="{{ $course->logo_url }}" alt="{{ $course->title }} logo" class="h-16 w-16 rounded-xl object-cover" />
        @else
          <div class="grid h-16 w-16 place-items-center rounded-xl bg-gray-100 font-serif text-2xl text-gray-400">{{ mb_substr($course->title, 0, 1) }}</div>
        @endif

        <div class="mt-4 flex-1">
          <h3 class="font-semibold leading-snug">{{ $course->title }}</h3>
          @if ($course->starts_on)
            <p class="mt-2 inline-flex items-center gap-1.5 text-sm text-gray-500">
              <svg class="h-4 w-4 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
              Starts <time datetime="{{ $course->starts_on->toDateString() }}" class="font-medium text-ink">{{ $course->starts_on->format('d M Y') }}</time>
            </p>
          @endif
        </div>

        @php($enquiryUrl = $course->enquiryUrl())
        @if ($course->syllabus_url || $enquiryUrl)
          <div class="mt-5 flex items-center gap-2">
            @if ($course->syllabus_url)
              <a href="{{ $course->syllabus_url }}" download="{{ $course->slug }}-syllabus.pdf"
                 class="inline-flex flex-1 items-center justify-center gap-2 rounded-lg border border-gray-300 py-2.5 text-sm font-medium transition duration-300 hover:border-crimson hover:text-crimson">
                <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V3h12v6M6 18H4a1 1 0 0 1-1-1v-6a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v6a1 1 0 0 1-1 1h-2"/><rect x="6" y="14" width="12" height="7"/></svg>
                Syllabus PDF
              </a>
            @endif
            @if ($enquiryUrl)
              <a href="{{ $enquiryUrl }}" target="_blank" rel="noopener"
                 title="Contact us on WhatsApp" aria-label="Contact us on WhatsApp about {{ $course->title }}"
                 class="grid h-10 w-10 shrink-0 place-items-center rounded-full bg-[#25D366] text-white shadow-sm transition duration-300 hover:scale-110 hover:bg-[#1ebe5a]">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" fill-rule="evenodd"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm4.5 12.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.2-.3-.2-.5-.3z"/></svg>
              </a>
            @endif
          </div>
        @endif
      </article>
    @endforeach
  </div>

  <div id="coursesDots" class="mt-5 flex justify-center gap-2"></div>
</section>

@push('scripts')
  <script src="{{ asset('assets/js/courses-slider.js') }}"></script>
@endpush
