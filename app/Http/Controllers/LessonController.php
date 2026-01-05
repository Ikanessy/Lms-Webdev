<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lesson;
class LessonController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request) { 
    $lesson = new Lesson();
    
    $lesson->course_id = $request->course_id; 
    $lesson->title = $request->title;
    $lesson->content = $request->input('content');
    $lesson->video_url = $request->video_url;
    $lesson->save();

    // I-redirect pabalik sa course show page gamit ang ID mula sa request
    return redirect()->route('courses.show', $request->course_id);
}

    /**
     * Display the specified resource.
     */
    public function show($id)
{
    // Kukunin ang lesson gamit ang ID nito
    $lesson = \App\Models\Lesson::findOrFail($id);

    // NAPAKAHALAGA: Ito ang magpapakita ng show.blade.php na ginawa natin
    return view('lessons.show', compact('lesson'));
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
}
