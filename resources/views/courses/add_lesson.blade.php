<script src="https://cdn.tailwindcss.com"></script>
<body class="p-10">
    <h1 class="text-2xl font-bold mb-5">Add Lesson to: {{ $course->title }}</h1>

    <form action="{{ route('lessons.store') }}" method="POST" class="space-y-4">
        @csrf
        <input type="hidden" name="course_id" value="{{ $course->id }}">
        
        <div>
            <label class="block">Lesson Title:</label>
            <input type="text" name="title" class="border p-2 w-full" required>
        </div>

        <div>
            <label class="block">Lesson Content (or Video Link):</label>
            <textarea name="content" class="border p-2 w-full" rows="5" required></textarea>
        </div>

        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Save Lesson</button>
    </form>
</body>