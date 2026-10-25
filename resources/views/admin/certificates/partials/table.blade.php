{{-- Certificates table, shared by the index page and the dashboard --}}
@if ($certificates->isEmpty())
  <p class="py-8 text-center text-sm text-gray-500">No certificates found.</p>
@else
  <div class="-mx-6 overflow-x-auto">
    <table class="w-full min-w-[720px] text-left text-sm">
      <thead class="border-y border-gray-100 bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
        <tr>
          <th class="px-6 py-3 font-medium">Certificate ID</th>
          <th class="px-6 py-3 font-medium">Student</th>
          <th class="px-6 py-3 font-medium">Course</th>
          <th class="px-6 py-3 font-medium">Cycle</th>
          <th class="px-6 py-3 font-medium">Issued</th>
          <th class="px-6 py-3 font-medium">Status</th>
          <th class="px-6 py-3 text-right font-medium">Actions</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-gray-100">
        @foreach ($certificates as $certificate)
          <tr>
            <td class="px-6 py-3 font-semibold">{{ $certificate->code }}</td>
            <td class="px-6 py-3">{{ $certificate->student->full_name }}</td>
            <td class="px-6 py-3">{{ $certificate->course->title }}</td>
            <td class="px-6 py-3">{{ $certificate->cycle_number }}</td>
            <td class="px-6 py-3">{{ $certificate->issued_on->format('d M Y') }}</td>
            <td class="px-6 py-3">
              @if ($certificate->isRevoked())
                <span class="rounded-full bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700">Revoked</span>
              @else
                <span class="rounded-full bg-green-50 px-2.5 py-1 text-xs font-semibold text-green-700">Verified</span>
              @endif
            </td>
            <td class="space-x-3 whitespace-nowrap px-6 py-3 text-right">
              <a href="{{ route('certificates.show', $certificate->code) }}" target="_blank" class="font-medium text-gray-600 hover:text-ink">View</a>
              <a href="{{ route('admin.certificates.edit', $certificate) }}" class="font-medium text-crimson hover:text-crimson-deep">Edit</a>
              <x-admin.delete-button :action="route('admin.certificates.destroy', $certificate)" :confirm="'Delete certificate '.$certificate->code.'?'" />
            </td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
@endif
