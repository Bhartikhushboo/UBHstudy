<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

use App\Models\StudyMaterial;
use App\Models\Topic;
use App\Models\FileType;
use App\Models\SyllabusClass;
use App\Models\Subject;
use App\Models\Chapter;

class StudyMaterialController extends Controller
{
    public function index(Request $request)
    {
        $classId    = $request->input('class_id');
        $subjectId  = $request->input('subject_id');
        $chapterId  = $request->input('chapter_id');
        $fileTypeId = $request->input('file_type_id');
        $status     = $request->input('status');

        $materials = StudyMaterial::with('topic.chapter.syllabusClass', 'topic.chapter.subject', 'fileType')
            ->when($classId, function($q) use ($classId) {
                $q->whereHas('topic.chapter', fn($q) => $q->where('class_id', $classId));
            })
            ->when($subjectId, function($q) use ($subjectId) {
                $q->whereHas('topic.chapter', fn($q) => $q->where('subject_id', $subjectId));
            })
            ->when($chapterId, function($q) use ($chapterId) {
                $q->whereHas('topic', fn($q) => $q->where('chapter_id', $chapterId));
            })
            ->when($fileTypeId, fn($q) => $q->where('file_type_id', $fileTypeId))
            ->when($status, fn($q) => $q->where('status', $status))
            ->orderBy('created_at', 'desc')
            ->get();

        $classes   = SyllabusClass::all();
        $fileTypes = FileType::all();

        return view('admin.content.index', compact('materials', 'classes', 'fileTypes'));
    }

    public function create()
    {
        $classes   = SyllabusClass::with('subjects')->get();
        $chapters  = Chapter::with('topics')->orderBy('chapter_no')->get();
        $fileTypes = FileType::all();
        return view('admin.content.create', compact('classes', 'chapters', 'fileTypes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'topic_id'        => 'required|exists:topics,id',
            'file_type_id'    => 'required|exists:file_types,id',
            'title'           => 'required|string|max:300',
            'content'         => 'required|string',
            'difficulty'      => 'required|in:easy,medium,hard',
            'total_marks'     => 'nullable|numeric',
            'time_allowed'    => 'nullable|numeric',
            'total_questions' => 'nullable|numeric',
            'status'          => 'required|in:draft,published,archived',
        ]);

        // Generate Slug: class-slug/subject-slug/chapter-slug/topic-slug/file-type-slug
        $topic = Topic::with('chapter.syllabusClass', 'chapter.subject')->find($validated['topic_id']);
        $fileType = FileType::find($validated['file_type_id']);
        
        $slug = $topic->chapter->syllabusClass->slug . '/' .
                $topic->chapter->subject->slug . '/' .
                $topic->chapter->slug . '/' .
                $topic->slug . '/' .
                $fileType->slug;

        $validated['slug'] = $slug;
        $validated['created_by'] = Auth::guard('admin')->id();

        if ($validated['status'] === 'published') {
            $validated['published_at'] = now();
        }

        StudyMaterial::create($validated);

        return redirect()->route('admin.content.index')->with('success', 'Study material created successfully!');
    }

    public function edit($id)
    {
        $material  = StudyMaterial::findOrFail($id);
        $classes   = SyllabusClass::with('subjects.chapters.topics')->get();
        $fileTypes = FileType::all();
        
        // Find current hierarchy for cascading dropdowns
        $currentTopic = Topic::with('chapter.subject')->find($material->topic_id);
        $currentChapterId = $currentTopic->chapter_id;
        $currentSubjectId = $currentTopic->chapter->subject_id;
        $currentClassId   = $currentTopic->chapter->class_id;

        return view('admin.content.edit', compact(
            'material', 'classes', 'fileTypes', 
            'currentTopic', 'currentChapterId', 'currentSubjectId', 'currentClassId'
        ));
    }

    public function update(Request $request, $id)
    {
        $material = StudyMaterial::findOrFail($id);

        $validated = $request->validate([
            'topic_id'        => 'required|exists:topics,id',
            'file_type_id'    => 'required|exists:file_types,id',
            'title'           => 'required|string|max:300',
            'content'         => 'required|string',
            'difficulty'      => 'required|in:easy,medium,hard',
            'total_marks'     => 'nullable|numeric',
            'time_allowed'    => 'nullable|numeric',
            'total_questions' => 'nullable|numeric',
            'status'          => 'required|in:draft,published,archived',
        ]);

        // Generate Slug
        $topic = Topic::with('chapter.syllabusClass', 'chapter.subject')->find($validated['topic_id']);
        $fileType = FileType::find($validated['file_type_id']);
        
        $slug = $topic->chapter->syllabusClass->slug . '/' .
                $topic->chapter->subject->slug . '/' .
                $topic->chapter->slug . '/' .
                $topic->slug . '/' .
                $fileType->slug;

        $validated['slug'] = $slug;

        if ($validated['status'] === 'published' && !$material->published_at) {
            $validated['published_at'] = now();
        }

        $material->update($validated);

        return redirect()->route('admin.content.index')->with('success', 'Study material updated successfully!');
    }

    public function destroy($id)
    {
        $material = StudyMaterial::findOrFail($id);
        $material->delete();

        return redirect()->route('admin.content.index')->with('success', 'Study material deleted successfully!');
    }
}
