<?php

namespace App\Http\Controllers;

use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\StudyMaterial;

class HomeController extends Controller
{
    public function index()
    {
        $subjectCount = Subject::count();
        $chapterCount = Chapter::count();
        $topicCount   = Topic::count();
        $fileCount    = StudyMaterial::count();

        // Get subjects with their counts for the grid
        $subjects = Subject::withCount(['chapters', 'chapters as topics_count' => function($query) {
            $query->join('topics', 'chapters.id', '=', 'topics.chapter_id');
        }])->orderBy('order_index')->get();

        // Note: The topics_count above might not be aggregate-able easily in Laravel 8/9 with plain eloquent if many-to-many or deep relations.
        // Let's use a simpler approach for topics count per subject.
        $subjects = Subject::all()->map(function($subject) {
            $subject->chapters_count = Chapter::where('subject_id', $subject->id)->count();
            $subject->topics_count = Topic::whereHas('chapter', function($q) use ($subject) {
                $q->where('subject_id', $subject->id);
            })->count();
            return $subject;
        });

        return view('home', compact('subjectCount', 'chapterCount', 'topicCount', 'fileCount', 'subjects'));
    }
}
