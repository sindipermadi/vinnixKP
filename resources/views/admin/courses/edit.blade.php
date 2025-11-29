{{-- Hanya isi form, tanpa layout --}}
<h1 class="text-xl font-semibold text-gray-800 mb-4">Edit Course</h1>

<form method="POST" action="{{ route('admin.courses.update', $course) }}" class="space-y-4">
    @csrf
    @method('PUT')

    {{-- Title --}}
    <div>
        <label class="text-sm font-medium text-gray-700">Judul Course</label>
        <input type="text" name="title"
               value="{{ old('title', $course->title) }}"
               class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500" required>
    </div>

    {{-- Mentor --}}
    <div>
        <label class="text-sm font-medium text-gray-700">Mentor</label>
        <select name="mentor_id"
                class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500" required>
            <option value="">-- Pilih Mentor --</option>
            @foreach($mentors as $mentor)
                <option value="{{ $mentor->id }}"
                    @selected(old('mentor_id', $course->mentor_id) == $mentor->id)>
                    {{ $mentor->name }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Deskripsi --}}
    <div>
        <label class="text-sm font-medium text-gray-700">Deskripsi</label>
        <textarea name="description" rows="5"
                  class="mt-1 w-full rounded-md border-gray-300 shadow-sm focus:ring-blue-500">{{ old('description', $course->description) }}</textarea>
    </div>

    {{-- Buttons --}}
    <div class="flex justify-end gap-3 pt-2">
        <a href="{{ route('admin.courses.index') }}"
           class="px-4 py-2 rounded-full border text-gray-600 bg-gray-50 hover:bg-gray-100">
           Batal
        </a>
        <button type="submit"
                class="px-5 py-2 rounded-full bg-blue-500 text-white hover:bg-blue-600">
            Update
        </button>
    </div>
</form>
