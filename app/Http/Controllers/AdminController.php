<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\StudyMaterial;
use App\Models\Topic;
use App\Models\SyllabusClass;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalFiles = StudyMaterial::count();
        $published  = StudyMaterial::where('status', 'published')->count();
        $drafts     = StudyMaterial::where('status', 'draft')->count();
        $topicsCovered = Topic::has('studyMaterials')->count();

        $recent = StudyMaterial::with('topic.chapter', 'fileType')
                    ->orderBy('created_at', 'desc')
                    ->take(5)
                    ->get();

        return view('admin.dashboard', compact('totalFiles', 'published', 'drafts', 'topicsCovered', 'recent'));
    }

    public function structure(Request $request)
    {
        $classes   = SyllabusClass::with('subjects')->get();
        $subjects  = \App\Models\Subject::all();

        $filterClass     = $request->input('filter_class');
        $filterSubject   = $request->input('filter_subject');
        $selectedChapterId = $request->input('selected_chapter');

        $chapters = \App\Models\Chapter::with('subject')
            ->when($filterClass,   fn($q) => $q->where('class_id',   $filterClass))
            ->when($filterSubject, fn($q) => $q->where('subject_id', $filterSubject))
            ->orderBy('subject_id')
            ->orderBy('chapter_no')
            ->get();

        $selectedChapter = $selectedChapterId
            ? \App\Models\Chapter::find($selectedChapterId)
            : null;

        $topics = $selectedChapter
            ? \App\Models\Topic::where('chapter_id', $selectedChapter->id)
                ->orderBy('order_index')
                ->get()
            : collect();

        return view('admin.structure', compact(
            'classes', 'subjects', 'chapters',
            'filterClass', 'filterSubject',
            'selectedChapter', 'selectedChapterId', 'topics'
        ));
    }

    public function settings()
    {
        return view('admin.settings');
    }
}
