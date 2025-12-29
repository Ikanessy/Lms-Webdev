<script src="https://cdn.tailwindcss.com"></script>
<body class="p-10 bg-gray-50">
    <div class="max-w-2xl mx-auto">
        <a href="/courses" class="text-sm text-blue-600">← Back to Courses</a>
        <h1 class="text-3xl font-bold mt-4">Lesson List</h1>
        
        <div class="mt-8 space-y-4">
            @foreach($lessons as $lesson)
                <div class="bg-white p-6 rounded-lg shadow-sm border">
                    <h2 class="text-xl font-bold">{{ $lesson->title }}</h2>
                    <p class="text-gray-700 mt-2">{{ $lesson->content }}</p>
                </div>
            @endforeach
        </div>
    </div>
</body>