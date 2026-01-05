<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center px-4">
            <h2 class="font-extrabold text-2xl text-gray-900 tracking-tight">
                {{ __('Explore Courses') }}
            </h2>
            {{-- Professional Green Button for Admin --}}
            @if(auth()->user() && auth()->user()->role == 1)
                <a href="{{ route('courses.create') }}" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-2.5 rounded-xl font-bold transition-all shadow-lg active:scale-95 flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Add New Course
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            {{-- Success Notification --}}
            @if(session('success'))
                <div class="bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 p-4 mb-8 rounded-r-xl shadow-sm animate-pulse">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Professional Course Grid --}}
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                @foreach ($courses as $course)
                    <div class="bg-white rounded-[2rem] shadow-sm border border-gray-100 overflow-hidden flex flex-col h-full hover:shadow-2xl hover:-translate-y-2 transition-all duration-300">
                        
                        {{-- Course Thumbnail with Gradient Overlay --}}
                        <div class="h-52 bg-gray-200 relative overflow-hidden group">
                            @if($course->image)
                                <img src="{{ asset('storage/' . $course->image) }}" alt="Course" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                            @else
                                <div class="w-full h-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center">
                                    <span class="text-white text-6xl font-black opacity-30 uppercase">{{ substr($course->title, 0, 1) }}</span>
                                </div>
                            @endif
                            <div class="absolute inset-0 bg-black/10 group-hover:bg-black/0 transition-colors"></div>
                        </div>

                        {{-- Course Content --}}
                        <div class="p-8 flex-grow">
                            <div class="flex items-center gap-2 mb-3">
                                <span class="bg-indigo-50 text-indigo-600 text-[10px] font-bold px-2.5 py-1 rounded-full uppercase tracking-widest">Premium Course</span>
                            </div>
                            <h2 class="text-2xl font-black text-gray-800 mb-3 leading-tight">{{ $course->title }}</h2>
                            <p class="text-gray-500 text-sm leading-relaxed line-clamp-2">
                                {{ $course->description ?? 'Start your journey today with this comprehensive course designed for masters.' }}
                            </p>
                        </div>

                        {{-- Action Buttons --}}
                        <div class="px-8 pb-8 pt-0 space-y-3">
                            <a href="{{ route('courses.show', $course->id) }}" class="block w-full text-center bg-gray-900 text-white py-3.5 rounded-2xl font-bold hover:bg-gray-800 transition-all shadow-md active:scale-95">
                                View Lessons
                            </a>
                            
                            @if(auth()->check() && auth()->user()->role == 1)
                                <a href="{{ route('courses.addLesson', $course->id) }}" class="block w-full text-center border-2 border-indigo-100 text-indigo-600 hover:bg-indigo-50 py-3 rounded-2xl font-bold transition-all text-sm">
                                    + Add Lessons
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Empty State --}}
            @if($courses->isEmpty())
                <div class="text-center py-24 bg-white rounded-[3rem] border-2 border-dashed border-gray-100 mt-6 shadow-inner">
                    <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor font-light"><path d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" /></svg>
                    </div>
                    <p class="text-gray-400 font-semibold text-lg">Your library is currently empty.</p>
                </div>
            @endif
            
        </div>
    </div>
</x-app-layout>