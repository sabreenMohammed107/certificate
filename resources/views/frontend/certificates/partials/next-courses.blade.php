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
      @include('frontend.courses.partials.card', ['class' => 'w-[80%] shrink-0 snap-start sm:w-[calc(50%-10px)] lg:w-[calc((100%-40px)/3)]'])
    @endforeach
  </div>

  <div id="coursesDots" class="mt-5 flex justify-center gap-2"></div>
</section>

@push('scripts')
  <script src="{{ asset('assets/js/courses-slider.js') }}"></script>
@endpush
