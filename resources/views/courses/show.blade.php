<x-app-layout>

<div class="max-w-3xl mx-auto py-6 space-y-4">

    <h1 class="text-2xl font-bold">{{ $course->title }}</h1>

    <p class="text-gray-600">{{ $course->description }}</p>

    <p class="mt-3">
        <strong>Mentor:</strong> {{ $course->mentor->name ?? '-' }}
    </p>

    <form action="{{ route('student.courses.enroll', $course->id) }}" method="POST">
        @csrf
        <button class="px-4 py-2 bg-blue-500 text-white rounded-lg">
            Enroll Course
        </button>
    </form>

</div>

</x-app-layout>
