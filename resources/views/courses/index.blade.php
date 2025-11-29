<x-app-layout>

<div class="max-w-4xl mx-auto py-6">

    <h1 class="text-2xl font-bold mb-4">All Courses</h1>

    @foreach($courses as $course)
        <a href="{{ route('student.courses.show', $course->id) }}" class="block p-4 bg-white rounded-xl shadow mb-3">
            <p class="text-lg font-semibold">{{ $course->title }}</p>
            <p class="text-sm text-gray-500">
                Mentor: {{ $course->mentor->name ?? '-' }}
            </p>
        </a>
    @endforeach

    <div class="mt-4">
        {{ $courses->links() }}
    </div>

</div>

</x-app-layout>
