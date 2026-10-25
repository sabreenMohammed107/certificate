@extends('layouts.admin')

@section('title', 'Courses')

@section('content')
  <x-admin.card>
    <div class="mb-5 flex items-center justify-between gap-3">
      <p class="text-sm text-gray-500">Offered courses appear in the “Next courses” slider on certificate pages.</p>
      <a href="{{ route('admin.courses.create') }}" class="shrink-0 rounded-lg bg-crimson px-3 py-2 text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">New course</a>
    </div>

    @if ($courses->isEmpty())
      <p class="py-8 text-center text-sm text-gray-500">No courses yet.</p>
    @else
      <div class="-mx-6 overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
          <thead class="border-y border-gray-100 bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
            <tr>
              <th class="px-6 py-3 font-medium">Course</th>
              <th class="px-6 py-3 font-medium">Starts</th>
              <th class="px-6 py-3 font-medium">Order</th>
              <th class="px-6 py-3 font-medium">Offered</th>
              <th class="px-6 py-3 font-medium">Syllabus</th>
              <th class="px-6 py-3 font-medium">Certificates</th>
              <th class="px-6 py-3 text-right font-medium">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach ($courses as $course)
              <tr>
                <td class="px-6 py-3">
                  <div class="flex items-center gap-3">
                    @if ($course->logo_url)
                      <img src="{{ $course->logo_url }}" alt="" class="h-9 w-9 rounded-lg object-cover" />
                    @else
                      <div class="grid h-9 w-9 place-items-center rounded-lg bg-gray-100 font-serif text-gray-400">{{ mb_substr($course->title, 0, 1) }}</div>
                    @endif
                    <span class="font-semibold">{{ $course->title }}</span>
                  </div>
                </td>
                <td class="whitespace-nowrap px-6 py-3">{{ $course->starts_on?->format('d M Y') ?? '—' }}</td>
                <td class="px-6 py-3">{{ $course->sort_order }}</td>
                <td class="px-6 py-3">{{ $course->is_offered ? 'Yes' : 'No' }}</td>
                <td class="px-6 py-3">
                  @if ($course->syllabus_url)
                    <a href="{{ $course->syllabus_url }}" target="_blank" class="text-crimson hover:text-crimson-deep">PDF ↗</a>
                  @else
                    —
                  @endif
                </td>
                <td class="px-6 py-3">{{ $course->certificates_count }}</td>
                <td class="space-x-3 whitespace-nowrap px-6 py-3 text-right">
                  <a href="{{ route('admin.courses.edit', $course) }}" class="font-medium text-crimson hover:text-crimson-deep">Edit</a>
                  <x-admin.delete-button :action="route('admin.courses.destroy', $course)" :confirm="'Delete the course '.$course->title.'?'" />
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

    <div class="mt-6">{{ $courses->links() }}</div>
  </x-admin.card>
@endsection
