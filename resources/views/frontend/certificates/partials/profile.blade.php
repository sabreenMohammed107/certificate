{{-- Personal data --}}
<section @class(['rounded-2xl border border-gray-200 bg-white p-6 shadow-sm', 'lg:col-span-3' => ! $hasPerformance])>
  <div class="flex items-center gap-4">
    {{-- Avatar: photo, else the default for the gender; initials if neither exists or the image fails to load --}}
    <div class="relative h-16 w-16 shrink-0">
      <div class="absolute inset-px grid place-items-center rounded-full bg-crimson text-xl font-semibold text-white">{{ $student->initials }}</div>
      @if ($student->display_avatar_url)
        <img src="{{ $student->display_avatar_url }}" alt="{{ $student->full_name }}" class="absolute inset-0 h-full w-full rounded-full object-cover" onerror="this.remove()" />
      @endif
    </div>
    <h2 class="text-lg font-semibold">{{ $student->full_name }}</h2>
  </div>

  <ul class="mt-6 space-y-3 text-sm">
    @if ($student->whatsapp_url)
      <li>
        <a href="{{ $student->whatsapp_url }}" target="_blank" rel="noopener" class="flex items-center gap-3 text-gray-600 transition duration-300 hover:text-crimson">
          <svg class="h-5 w-5 text-green-600" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-8.6 15.1L2 22l5-1.3A10 10 0 1 0 12 2zm4.5 12.1c-.2-.1-1.5-.7-1.7-.8-.2-.1-.4-.1-.6.1l-.8 1c-.1.2-.3.2-.5.1a6.7 6.7 0 0 1-3.3-2.9c-.2-.4.2-.4.7-1.3.1-.2 0-.3 0-.5l-.8-1.8c-.2-.5-.4-.4-.6-.4h-.5a1 1 0 0 0-.7.3 3 3 0 0 0-.9 2.2 5.2 5.2 0 0 0 1.1 2.7 11.8 11.8 0 0 0 4.5 4c1.7.7 2.3.8 3.2.6.5-.1 1.5-.6 1.7-1.2.2-.6.2-1.1.2-1.2-.1-.2-.3-.2-.5-.3z"/></svg>
          {{ $student->phone }}
        </a>
      </li>
    @endif
    @if ($student->email)
      <li>
        <a href="mailto:{{ $student->email }}" class="flex items-center gap-3 text-gray-600 transition duration-300 hover:text-crimson">
          <svg class="h-5 w-5 text-crimson" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
          <span class="truncate">{{ $student->email }}</span>
        </a>
      </li>
    @endif
    @if ($student->linkedin_url)
      <li>
        <a href="{{ $student->linkedin_url }}" target="_blank" rel="noopener" class="flex items-center gap-3 text-gray-600 transition duration-300 hover:text-crimson">
          <svg class="h-5 w-5 text-[#0A66C2]" viewBox="0 0 24 24" fill="currentColor"><path d="M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5zM3 9.5h4V21H3zM9.5 9.5h3.8v1.6h.1c.5-1 1.8-2 3.8-2 4 0 4.8 2.6 4.8 6V21h-4v-5.3c0-1.3 0-2.9-1.8-2.9s-2 1.4-2 2.8V21h-4z"/></svg>
          LinkedIn
        </a>
      </li>
    @endif
    @if ($student->github_url)
      <li>
        <a href="{{ $student->github_url }}" target="_blank" rel="noopener" class="flex items-center gap-3 text-gray-600 transition duration-300 hover:text-crimson">
          <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2a10 10 0 0 0-3.2 19.5c.5.1.7-.2.7-.5v-1.7c-2.8.6-3.4-1.3-3.4-1.3-.4-1.2-1.1-1.5-1.1-1.5-.9-.6.1-.6.1-.6 1 .1 1.5 1 1.5 1 .9 1.6 2.4 1.1 3 .9.1-.7.4-1.1.6-1.4-2.2-.3-4.6-1.1-4.6-5a3.9 3.9 0 0 1 1-2.7 3.6 3.6 0 0 1 .1-2.7s.8-.3 2.8 1a9.6 9.6 0 0 1 5 0c1.9-1.3 2.8-1 2.8-1 .5 1.4.2 2.4.1 2.7a3.9 3.9 0 0 1 1 2.7c0 3.9-2.3 4.7-4.6 5 .4.3.7.9.7 1.9V21c0 .3.2.6.7.5A10 10 0 0 0 12 2z"/></svg>
          GitHub
        </a>
      </li>
    @endif
  </ul>

  @unless ($certificate->isRevoked())
    @if ($student->cv_path || $certificate->certificate_path)
      <div class="mt-6 grid gap-2">
        @if ($student->cv_path)
          <a href="{{ route('certificates.cv', $certificate->code) }}" class="rounded-xl border border-gray-300 py-2.5 text-center text-sm font-medium transition duration-300 hover:bg-gray-50">Download CV</a>
        @endif
        @if ($certificate->certificate_path)
          <a href="{{ route('certificates.pdf', $certificate->code) }}" class="rounded-xl bg-crimson py-2.5 text-center text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">Download Verified Certificate</a>
        @endif
      </div>
    @endif
  @endunless
</section>
