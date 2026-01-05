<!DOCTYPE html>
<html>
<head>
    <title>Add Course</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-10">
    <h1 class="text-2xl font-bold mb-5">Create New Course</h1>

    <form action="{{ route('courses.store') }}" method="POST" class="space-y-4" enctype="multipart/form-data">
        @csrf
        <div>
            <label class="block">Name of Course (Title):</label>
            <input type="text" name="title" class="border p-2 w-full" required>
        </div>

        <div>
            <label class="block">Description:</label>
            <textarea name="description" class="border p-2 w-full" required></textarea>
        </div>
<div class="mb-4">
    <label class="block text-sm font-bold mb-2">Course Thumbnail</label>
    <input type="file" name="image" class="w-full border p-2 rounded focus:outline-none focus:ring-2 focus:ring-blue-500">
</div>
        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
            Save Course
        </button>
    </form>
    
</body>
</html>