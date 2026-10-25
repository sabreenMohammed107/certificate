{{-- Course form fields, shared by create and edit --}}
<x-admin.card class="max-w-3xl">
  <div class="grid gap-4 sm:grid-cols-2">
    <div class="sm:col-span-2">
      <x-admin.input name="title" label="Title" :value="$course->title" required />
    </div>
    <x-admin.input name="slug" label="Slug" :value="$course->slug" hint="Leave empty to generate it from the title." />
    <x-admin.input name="sort_order" label="Display order" type="number" min="0" :value="$course->sort_order" />
    <x-admin.input name="starts_on" label="Start date" type="date" :value="$course->starts_on?->format('Y-m-d')" hint="Shown on the course card. Optional." />
    <x-admin.input name="whatsapp_number" label="WhatsApp number" type="tel" :value="$course->whatsapp_number"
                   placeholder="+20 109 087 3748"
                   :hint="'Optional. Defaults to the academy number (+'.config('academy.whatsapp_number').').'" />
    <x-admin.input name="logo" label="Logo" type="file" accept="image/*" preview
                   :current="$course->logo_url"
                   :hint="$course->logo_path ? 'Choose a file to replace it (max 20 MB).' : 'Square image, max 20 MB.'" />
    <x-admin.input name="syllabus" label="Syllabus PDF" type="file" accept="application/pdf"
                   :current="$course->syllabus_url"
                   :hint="$course->syllabus_path ? 'Choose a file to replace it (PDF, max 20 MB).' : 'PDF, max 20 MB.'" />
    <div class="sm:col-span-2">
      <x-admin.checkbox name="is_offered" label="Offered (show in “Next courses”)" :checked="$course->is_offered" />
    </div>
  </div>

  <div class="mt-6 flex gap-2">
    <button type="submit" class="rounded-xl bg-crimson px-5 py-2.5 text-sm font-semibold text-white transition duration-300 hover:bg-crimson-deep">Save course</button>
    <a href="{{ route('admin.courses.index') }}" class="rounded-xl border border-gray-300 px-4 py-2.5 text-sm font-medium transition duration-300 hover:bg-gray-50">Cancel</a>
  </div>
</x-admin.card>
