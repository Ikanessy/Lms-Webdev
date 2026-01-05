<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Course;
class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // Kukunin nito lahat ng courses sa database
    $courses = \App\Models\Course::all(); 
    return view('courses.index', compact('courses'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('courses.create');        
    }
    
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'title' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
    ]);

    $course = new Course();
    $course->title = $request->title;
    $course->description = $request->description;
    $course->user_id = 1;

    if ($request->hasFile('image')) {
        // I-save sa 'public/courses' folder
        $path = $request->file('image')->store('courses', 'public');
        $course->image = $path;
    }

    $course->save();
    return redirect()->route('courses.index');
}
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $course = \App\Models\Course::with('lessons')->findOrFail($id);
        return view('lessons.index', compact('course'));
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function addLesson($id)
{
    $course = \App\Models\Course::findOrFail($id);
    return view('courses.add_lesson', compact('course'));
}
}