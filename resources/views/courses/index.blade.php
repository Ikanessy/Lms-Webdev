<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Courses</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 p-6 md:p-12">

    <div class="max-w-7xl mx-auto">
        <div class="flex justify-between items-center mb-10">
            <h1 class="text-3xl font-extrabold text-gray-900 tracking-tight">All Courses</h1>
            <a href="/courses/create" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2.5 rounded-xl font-bold transition-all shadow-lg active:scale-95">
                + Add New Course
            </a>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-8 rounded-r-lg shadow-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            
            @foreach ($courses as $course)
                <div class="bg-white rounded-3xl shadow-sm border border-gray-200 overflow-hidden flex flex-col h-full hover:shadow-2xl transition-all duration-300 transform hover:-translate-y-2">
                   <div class="h-32 bg-gray-200 flex items-center justify-center relative overflow-hidden group">
@if($course->image)
<img src="{{ asset('storage/' . $course->image) }}" alt="Course Image" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
@else
<div class="w-full h-full bg-gradient-to-br from-blue-600 to-indigo-700 flex items-center justify-center">
<span class="text-white text-5xl font-black opacity-40 uppercase">{{ substr($course->title, 0, 1) }}</span>
</div>
@endif
<div class="absolute top-2 right-2 bg-white/20 px-3 py-1 rounded-full text-xs text-white backdrop-blur-sm">Course</div>
</div>

                    <div class="p-6 flex-grow">
                        <h2 class="text-xl font-bold text-gray-800 mb-2 leading-tight">{{ $course->title }}</h2>
                        <p class="text-gray-500 text-sm line-clamp-3">
                            {{ $course->description ?? 'No description provided yet for this course.' }}
                        </p>
                    </div>

                    <div class="p-6 pt-0 mt-auto bg-gray-50/50">
                        <div class="flex flex-col gap-3 pt-4">
                            <a href="{{ route('courses.show', $course->id) }}" 
                               class="w-full text-center bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-2xl font-bold text-sm transition-all shadow-md">
                                View Lessons
                            </a>
                            
                            <a href="{{ route('courses.addLesson', $course->id) }}" 
                               class="w-full text-center border-2 border-green-500 text-green-600 hover:bg-green-500 hover:text-white py-2.5 rounded-2xl font-bold text-sm transition-all">
                                + Add Lesson
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach

        </div> @if($courses->isEmpty())
            <div class="text-center py-20 bg-white rounded-3xl border-2 border-dashed border-gray-200">
                <p class="text-gray-400 font-medium">No courses found. Create your first one!</p>
            </div>
        @endif
    </div>

</body>
</html>