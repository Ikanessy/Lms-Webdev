<!DOCTYPE html>
<html>
<head>
    <title>Lesson List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10 bg-gray-100">
    <div class="max-w-3xl mx-auto">
        <a href="/courses" class="text-blue-500 mb-4 block">← Back to Courses</a>
        
        <h1 class="text-3xl font-bold mb-6">Lessons for {{ $course->title }}</h1>

        <div class="space-y-4">
            @forelse ($course->lessons as $lesson)
                <div class="bg-white p-6 rounded-lg shadow border-l-4 border-blue-500">
                    <h2 class="text-xl font-bold text-blue-600 hover:underline">
    <a href="{{ route('lessons.show', $lesson->id) }}">
        {{ $lesson->title }}
    </a>
</h2>
                </div>
            @empty
                <div class="bg-yellow-50 p-4 border border-yellow-200 rounded text-yellow-700 italic">
                </div>
            @endforelse
        </div>
    </div>
</body>
</html>