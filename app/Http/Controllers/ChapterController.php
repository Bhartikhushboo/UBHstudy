<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Chapter;
use App\Models\Subject;
use App\Models\SyllabusClass;

class ChapterController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id'   => 'required|exists:classes,id',
            'subject_id' => 'required|exists:subjects,id',
            'name'       => 'required|string|max:150',
            'chapter_no' => 'required|integer|min:1',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Ensure slug is unique per (class_id, subject_id)
        $base = $validated['slug'];
        $i = 1;
        while (Chapter::where('class_id', $validated['class_id'])
                       ->where('subject_id', $validated['subject_id'])
                       ->where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $base . '-' . $i++;
        }

        Chapter::create($validated);

        return redirect()->route('admin.structure', $request->only('filter_class', 'filter_subject'))
                         ->with('success', 'Chapter added successfully!');
    }

    public function update(Request $request, $id)
    {
        $chapter = Chapter::findOrFail($id);

        $validated = $request->validate([
            'name'       => 'required|string|max:150',
            'chapter_no' => 'required|integer|min:1',
        ]);

        $newSlug = Str::slug($validated['name']);
        $base = $newSlug;
        $i = 1;
        while (Chapter::where('class_id', $chapter->class_id)
                       ->where('subject_id', $chapter->subject_id)
                       ->where('slug', $newSlug)
                       ->where('id', '!=', $chapter->id)
                       ->exists()) {
            $newSlug = $base . '-' . $i++;
        }
        $validated['slug'] = $newSlug;

        $chapter->update($validated);

        return redirect()->route('admin.structure', $request->only('filter_class', 'filter_subject'))
                         ->with('success', 'Chapter updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $chapter = Chapter::findOrFail($id);
        $chapter->delete();

        return redirect()->route('admin.structure', $request->only('filter_class', 'filter_subject'))
                         ->with('success', 'Chapter deleted successfully!');
    }
}
