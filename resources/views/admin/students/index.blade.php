@extends('layouts.admin')

@section('title', 'Students')

@section('content')
  <x-admin.card>
    <div class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <form method="GET" action="{{ route('admin.students.index') }}" class="flex gap-2">
        <input type="search" name="search" value="{{ $search }}" placeholder="Search name or email…" aria-label="Search students" class="field sm:w-72" />
        <button type="submit" class="rounded-lg border border-gray-300 px-3 py-2 text-sm font-medium transition duration-300 hover:bg-gray-50">Search</button>
      </form>
      <a href="{{ route('admin.students.create') }}" class="rounded-lg bg-crimson px-3 py-2 text-center text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">New student</a>
    </div>

    @if ($students->isEmpty())
      <p class="py-8 text-center text-sm text-gray-500">No students found.</p>
    @else
      <div class="-mx-6 overflow-x-auto">
        <table class="w-full min-w-[640px] text-left text-sm">
          <thead class="border-y border-gray-100 bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
            <tr>
              <th class="px-6 py-3 font-medium">Name</th>
              <th class="px-6 py-3 font-medium">Email</th>
              <th class="px-6 py-3 font-medium">Phone</th>
              <th class="px-6 py-3 font-medium">Certificates</th>
              <th class="px-6 py-3 text-right font-medium">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @foreach ($students as $student)
              <tr>
                <td class="px-6 py-3">
                  <div class="flex items-center gap-3">
                    <div class="relative h-9 w-9 shrink-0">
                      <div class="absolute inset-px grid place-items-center rounded-full bg-crimson text-xs font-semibold text-white">{{ $student->initials }}</div>
                      @if ($student->display_avatar_url)
                        <img src="{{ $student->display_avatar_url }}" alt="" class="absolute inset-0 h-full w-full rounded-full object-cover" onerror="this.remove()" />
                      @endif
                    </div>
                    <span class="font-semibold">{{ $student->full_name }}</span>
                  </div>
                </td>
                <td class="px-6 py-3">{{ $student->email ?? '—' }}</td>
                <td class="px-6 py-3">{{ $student->phone ?? '—' }}</td>
                <td class="px-6 py-3">{{ $student->certificates_count }}</td>
                <td class="space-x-3 whitespace-nowrap px-6 py-3 text-right">
                  <a href="{{ route('admin.students.edit', $student) }}" class="font-medium text-crimson hover:text-crimson-deep">Edit</a>
                  <x-admin.delete-button :action="route('admin.students.destroy', $student)" :confirm="'Delete '.$student->full_name.' and all of their certificates?'" />
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif

    <div class="mt-6">{{ $students->links() }}</div>
  </x-admin.card>
@endsection
