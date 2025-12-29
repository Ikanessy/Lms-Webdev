<!DOCTYPE html>
<html>
<head>
    <title>Course List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">All Courses</h1>
        <a href="/courses/create" class="bg-green-500 text-white px-4 py-2 rounded"> + Add new course</a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-4">
        @foreach ($courses as $course)
            <div class="border p-4 rounded shadow-sm bg-white">
                <h2 class="text-xl font-semibold">{{ $course->title }}</h2>
                <p class="text-gray-600">{{ $course->description }}</p>
                <div class="mt-4">
                    <a href="{{ route('courses.addLesson', $course->id) }}" class="text-blue-500 hover:underline">
    + Add/View Lessons
</a>
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>