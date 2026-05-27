<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SyllabusClass;
use App\Models\Subject;
use App\Models\Chapter;
use App\Models\Topic;
use App\Models\StudyMaterial;

class StudyController extends Controller
{
    public function viewer(Request $request, $slug = null)
    {
        $classes = SyllabusClass::with(['subjects.chapters.topics.studyMaterials'])->get();

        $selectedTopic = null;
        $selectedTopicId = $request->query('topic');
        $selectedClassId = $request->has('class') ? (int) $request->query('class') : null;
        $selectedChapterId = null;
        $selectedSubjectId = null;

        // ── Slug-based routing ───────────────────────────────────────────────────
        if ($slug) {
            $material = StudyMaterial::where('slug', $slug)
                ->where('status', 'published')
                ->first();

            if ($material) {
                $selectedTopic = Topic::with(['chapter.subject', 'chapter.syllabusClass', 'studyMaterials.fileType'])
                    ->find($material->topic_id);
                $selectedTopic->active_material_id = $material->id;
            } else {
                // Parse composite slug: class/subject/chapter/topic[/...]
                $parts = explode('/', $slug);
                if (count($parts) >= 4) {
                    [$classSlug, $subjectSlug, $chapterSlug, $topicSlug] = $parts;

                    $selectedTopic = Topic::where('slug', $topicSlug)
                        ->whereHas('chapter', function ($q) use ($chapterSlug, $subjectSlug, $classSlug) {
                            $q->where('slug', $chapterSlug)
                                ->whereHas('syllabusClass', fn($cq) => $cq->where('slug', $classSlug))
                                ->whereHas('subject', fn($sq) => $sq->where('slug', $subjectSlug));
                        })
                        ->with(['chapter.subject', 'chapter.syllabusClass', 'studyMaterials.fileType'])
                        ->first();
                }
            }

            if (!$selectedTopic) {
                abort(404, 'The requested study material or topic could not be found.');
            }
        }

        // ── Topic query-param ────────────────────────────────────────────────────
        if (!$selectedTopic && $selectedTopicId) {
            $selectedTopic = Topic::with(['chapter.subject', 'chapter.syllabusClass', 'studyMaterials.fileType'])
                ->find($selectedTopicId);
        }

        // Redirect topic → slug URL
        if ($selectedTopic && !$slug) {
            $material = $selectedTopic->studyMaterials->where('status', 'published')->first();
            if ($material) {
                return redirect()->route('study.material', ['slug' => $material->slug]);
            }
        }

        // ── Class-button: redirect to first material in curriculum order ──────────
        if (!$selectedTopic && !$slug && !$selectedTopicId && $selectedClassId) {
            $cls = $classes->firstWhere('id', $selectedClassId);
            $firstMaterial = $cls ? $this->firstMaterialForClass($cls, $selectedClassId) : null;
            if ($firstMaterial) {
                return redirect()->route('study.material', ['slug' => $firstMaterial->slug]);
            }
            // No published content yet — fall through to empty state
        }

        // ── Absolute fallback → first published material across all classes ───────
        if (!$selectedTopic && !$slug && !$selectedTopicId && !$selectedClassId) {
            $material = StudyMaterial::where('status', 'published')
                ->orderBy('id', 'asc')
                ->first();

            if ($material) {
                return redirect()->route('study.material', ['slug' => $material->slug]);
            }
        }

        // ── Resolve IDs from selected topic ──────────────────────────────────────
        if ($selectedTopic) {
            $selectedTopicId = $selectedTopic->id;
            $selectedChapterId = $selectedTopic->chapter_id;
            $selectedSubjectId = $selectedTopic->chapter->subject_id;
            $selectedClassId = $selectedTopic->chapter->class_id;
        }

        if ($request->ajax()) {
            return view('partials.viewer-content', compact(
                'selectedTopic',
                'selectedClassId',
                'selectedSubjectId',
                'selectedChapterId',
                'selectedTopicId'
            ))->render();
        }

        $emptyState = null;

        return view('viewer', compact(
            'classes',
            'selectedTopic',
            'selectedClassId',
            'selectedSubjectId',
            'selectedChapterId',
            'selectedTopicId',
            'emptyState'
        ));
    }

    // ── /study/{classSlug} ────────────────────────────────────────────────────
    public function viewerClass(Request $request, $classSlug)
    {
        $classes = SyllabusClass::with(['subjects.chapters.topics.studyMaterials'])->get();

        $activeClass = SyllabusClass::where('slug', $classSlug)->firstOrFail();

        // Redirect to first material in curriculum order
        $cls = $classes->firstWhere('id', $activeClass->id);
        $firstMaterial = $cls ? $this->firstMaterialForClass($cls, $activeClass->id) : null;
        if ($firstMaterial) {
            return redirect()->route('study.material', ['slug' => $firstMaterial->slug]);
        }

        // Determine empty state message
        $subjects = $activeClass->subjects;
        if ($subjects->isEmpty()) {
            $emptyState = "No subjects have been added for <strong>{$activeClass->name}</strong> yet. Check back soon!";
        } else {
            $hasChapters = $subjects->contains(fn($s) => $s->chapters->where('class_id', $activeClass->id)->isNotEmpty());
            $emptyState = $hasChapters
                ? "No study materials are published for <strong>{$activeClass->name}</strong> yet."
                : "Subjects are set up for <strong>{$activeClass->name}</strong>, but no chapters have been added yet.";
        }

        return view('viewer', [
            'classes' => $classes,
            'selectedTopic' => null,
            'selectedClassId' => $activeClass->id,
            'selectedSubjectId' => null,
            'selectedChapterId' => null,
            'selectedTopicId' => null,
            'emptyState' => $emptyState,
        ]);
    }

    // ── /study/{classSlug}/{subjectSlug} ──────────────────────────────────────
    public function viewerSubject(Request $request, $classSlug, $subjectSlug)
    {
        $classes = SyllabusClass::with(['subjects.chapters.topics.studyMaterials'])->get();

        $activeClass = SyllabusClass::where('slug', $classSlug)->firstOrFail();
        $activeSubject = Subject::where('slug', $subjectSlug)->firstOrFail();

        // Redirect to first material in curriculum order for this subject
        $cls = $classes->firstWhere('id', $activeClass->id);
        $firstMaterial = $cls ? $this->firstMaterialForSubject($cls, $activeClass->id, $activeSubject->id) : null;
        if ($firstMaterial) {
            return redirect()->route('study.material', ['slug' => $firstMaterial->slug]);
        }

        // Determine empty state
        $chapters = Chapter::where('class_id', $activeClass->id)
            ->where('subject_id', $activeSubject->id)
            ->get();

        if ($chapters->isEmpty()) {
            $emptyState = "No chapters have been added to <strong>{$activeSubject->name}</strong> yet.";
        } else {
            $hasTopics = $chapters->contains(fn($c) => $c->topics()->exists());
            $emptyState = $hasTopics
                ? "No published materials found in <strong>{$activeSubject->name}</strong> yet."
                : "Chapters are set up in <strong>{$activeSubject->name}</strong>, but no topics have been added yet.";
        }

        return view('viewer', [
            'classes' => $classes,
            'selectedTopic' => null,
            'selectedClassId' => $activeClass->id,
            'selectedSubjectId' => $activeSubject->id,
            'selectedChapterId' => null,
            'selectedTopicId' => null,
            'emptyState' => $emptyState,
        ]);
    }
    // ── Helper: first published material for an entire class (curriculum order) ──
    private function firstMaterialForClass($cls, $classId): ?StudyMaterial
    {
        foreach ($cls->subjects as $subject) {
            $chapters = $subject->chapters
                ->filter(fn($c) => (int) $c->class_id === (int) $classId)
                ->sortBy('chapter_no');
            foreach ($chapters as $chapter) {
                foreach ($chapter->topics as $topic) {   // already ordered by order_index
                    $mat = $topic->studyMaterials->where('status', 'published')->first();
                    if ($mat)
                        return $mat;
                }
            }
        }
        return null;
    }

    // ── Helper: first published material for a specific subject (curriculum order) ─
    private function firstMaterialForSubject($cls, $classId, $subjectId): ?StudyMaterial
    {
        foreach ($cls->subjects as $subject) {
            if ((int) $subject->id !== (int) $subjectId)
                continue;
            $chapters = $subject->chapters
                ->filter(fn($c) => (int) $c->class_id === (int) $classId)
                ->sortBy('chapter_no');
            foreach ($chapters as $chapter) {
                foreach ($chapter->topics as $topic) {
                    $mat = $topic->studyMaterials->where('status', 'published')->first();
                    if ($mat)
                        return $mat;
                }
            }
        }
        return null;
    }
}
