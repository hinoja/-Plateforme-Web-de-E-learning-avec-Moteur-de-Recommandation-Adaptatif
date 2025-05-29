<?php

namespace App\Http\Controllers;

use App\Models\Lesson;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class LessonController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'course_id' => 'required|exists:courses,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_type' => 'required|in:video,text,quiz,file',
            'content' => 'required|string',
            'duration' => 'nullable|integer',
            'order' => 'required|integer',
            'is_free' => 'boolean',
            'media_url' => 'nullable|string',
        ]);

        $lesson = Lesson::create($validated);

        return response()->json([
            'message' => 'Leçon créée avec succès',
            'lesson' => $lesson
        ], 201);
    }

    public function update(Request $request, Lesson $lesson): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content_type' => 'required|in:video,text,quiz,file',
            'content' => 'required|string',
            'duration' => 'nullable|integer',
            'is_free' => 'boolean',
            'media_url' => 'nullable|string',
        ]);

        $lesson->update($validated);

        return response()->json([
            'message' => 'Leçon mise à jour avec succès',
            'lesson' => $lesson
        ]);
    }

    public function destroy(Lesson $lesson): JsonResponse
    {
        // Supprimer les fichiers associés si nécessaire
        if ($lesson->media_url) {
            Storage::delete($lesson->media_url);
        }

        $lesson->delete();

        return response()->json([
            'message' => 'Leçon supprimée avec succès'
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'lessons' => 'required|array',
            'lessons.*.id' => 'required|exists:lessons,id',
            'lessons.*.order' => 'required|integer|min:0',
        ]);

        foreach ($validated['lessons'] as $lessonData) {
            Lesson::where('id', $lessonData['id'])
                ->update(['order' => $lessonData['order']]);
        }

        return response()->json([
            'message' => 'Ordre des leçons mis à jour avec succès'
        ]);
    }
}
