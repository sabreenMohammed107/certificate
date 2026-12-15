{{-- Student form fields, shared by create and edit --}}
<x-admin.card class="max-w-3xl">
  <div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
      <x-admin.input name="full_name" label="Full name" :value="$student->full_name" required />
    </div>
    <x-admin.select name="gender" label="Gender" :options="\App\Enums\Gender::options()" :value="$student->gender?->value" placeholder="— Not set —" />
    <x-admin.input name="email" label="Email" type="email" :value="$student->email" />
    <x-admin.input name="phone" label="Phone / WhatsApp" type="tel" :value="$student->phone" placeholder="+20 100 234 5678" />
    <x-admin.input name="linkedin_url" label="LinkedIn URL" type="url" :value="$student->linkedin_url" />
    <x-admin.input name="github_url" label="GitHub URL" type="url" :value="$student->github_url" />
    <x-admin.input name="avatar" label="Avatar" type="file" accept="image/*" preview
                   :current="$student->avatar_url"
                   :hint="$student->avatar_path ? 'Choose a file to replace it (max 20 MB).' : 'JPG, PNG or WebP, max 20 MB. The default avatar for the gender is shown when empty.'" />
    <x-admin.input name="cv" label="CV (PDF)" type="file" accept="application/pdf"
                   :current="$student->cv_path ? route('admin.students.cv', $student) : null"
                   :hint="$student->cv_path ? 'Choose a file to replace it (PDF, max 20 MB).' : 'PDF, max 20 MB.'" />
  </div>

  <div class="mt-6 flex gap-2">
    <button type="submit" class="rounded-xl bg-crimson px-5 py-2.5 text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">Save student</button>
    <a href="{{ route('admin.students.index') }}" class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium transition duration-300 hover:bg-gray-50">Cancel</a>
  </div>
</x-admin.card>
