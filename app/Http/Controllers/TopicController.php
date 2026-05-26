<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Topic;

class TopicController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'chapter_id'  => 'required|exists:chapters,id',
            'name'        => 'required|string|max:200',
            'order_index' => 'required|integer|min:1',
        ]);

        $validated['slug'] = Str::slug($validated['name']);

        // Ensure slug uniqueness within chapter
        $base = $validated['slug'];
        $i = 1;
        while (Topic::where('chapter_id', $validated['chapter_id'])
                     ->where('slug', $validated['slug'])->exists()) {
            $validated['slug'] = $base . '-' . $i++;
        }

        Topic::create($validated);

        return redirect()->route('admin.structure', array_merge(
            $request->only('filter_class', 'filter_subject'),
            ['selected_chapter' => $validated['chapter_id']]
        ))->with('success', 'Topic added successfully!');
    }

    public function update(Request $request, $id)
    {
        $topic = Topic::findOrFail($id);

        $validated = $request->validate([
            'name'        => 'required|string|max:200',
            'order_index' => 'required|integer|min:1',
        ]);

        $newSlug = Str::slug($validated['name']);
        $base = $newSlug;
        $i = 1;
        while (Topic::where('chapter_id', $topic->chapter_id)
                     ->where('slug', $newSlug)
                     ->where('id', '!=', $topic->id)
                     ->exists()) {
            $newSlug = $base . '-' . $i++;
        }
        $validated['slug'] = $newSlug;

        $topic->update($validated);

        return redirect()->route('admin.structure', array_merge(
            $request->only('filter_class', 'filter_subject'),
            ['selected_chapter' => $topic->chapter_id]
        ))->with('success', 'Topic updated successfully!');
    }

    public function destroy(Request $request, $id)
    {
        $topic = Topic::findOrFail($id);
        $chapterId = $topic->chapter_id;
        $topic->delete();

        return redirect()->route('admin.structure', array_merge(
            $request->only('filter_class', 'filter_subject'),
            ['selected_chapter' => $chapterId]
        ))->with('success', 'Topic deleted successfully!');
    }
}
