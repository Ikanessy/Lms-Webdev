<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $lesson->title }} | Player</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 md:p-12">
    <div class="max-w-5xl mx-auto">
        <a href="{{ route('courses.show', $lesson->course_id) }}" class="text-blue-600 hover:underline mb-6 inline-block">
            ← Back to Lessons
        </a>

        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-200">
            <div class="aspect-video bg-black flex items-center justify-center relative">
                @if($lesson->video_url)
                    @php
                        // Kinukuha natin ang ID mula sa YouTube link para gumana ang embed
                        parse_str( parse_url( $lesson->video_url, PHP_URL_QUERY ), $my_array_of_vars );
                        $video_id = $my_array_of_vars['v'] ?? '';
                    @endphp

                    @if($video_id)
                        <iframe class="w-full h-full" 
                                src="https://www.youtube.com/embed/{{ $video_id }}" 
                                frameborder="0" 
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                allowfullscreen></iframe>
                    @else
                        <p class="text-white italic text-center px-4">Invalid YouTube URL. Please check the link in the lesson settings.</p>
                    @endif
                @else
                    <div class="text-center text-gray-400">
                        <svg class="mx-auto h-12 w-12 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                        </svg>
                        <p>No video available for this lesson.</p>
                    </div>
                @endif
            </div>

            <div class="p-8">
                <h1 class="text-3xl font-black text-gray-900 mb-4">{{ $lesson->title }}</h1>
                <div class="prose max-w-none text-gray-600 leading-relaxed">
                    {{ $lesson->content }}
                </div>
            </div>
        </div>
    </div>
</body>
</html>