<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\MaterialProgress;
use App\Models\Material;
use Illuminate\Http\Request;

class MyCourseController extends Controller
{
    /**
     * Display a listing of enrolled courses.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = $user->enrollments()->with('course.category');

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->active();
            } elseif ($request->status === 'completed') {
                $query->completed();
            }
        }

        $enrollments = $query->latest('enrolled_at')->paginate(12)->withQueryString();

        return view('participant.courses.index', compact('enrollments'));
    }

    /**
     * Display course learning page.
     */
    public function learn(Course $course)
    {
        $user = auth()->user();

        // Check enrollment
        $enrollment = $user->enrollments()
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment || !$enrollment->isActive()) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'Anda tidak memiliki akses ke course ini.');
        }

        $course->load([
            'category',
            'instructor',
            'modules' => function ($query) {
                $query->active()->ordered();
            },
            'modules.materials' => function ($query) {
                $query->active()->ordered();
            },
        ]);

        // Get user's progress
        $completedMaterialIds = MaterialProgress::where('user_id', $user->id)
            ->where('is_completed', true)
            ->pluck('material_id')
            ->toArray();

        return view('participant.courses.learn', compact('course', 'enrollment', 'completedMaterialIds'));
    }

    /**
     * Display material content.
     */
    public function material(Course $course, Material $material)
    {
        $user = auth()->user();

        // Check enrollment
        $enrollment = $user->enrollments()
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment || !$enrollment->isActive()) {
            return redirect()->route('courses.show', $course)
                ->with('error', 'Anda tidak memiliki akses ke course ini.');
        }

        // Ensure material belongs to course
        if ($material->module->course_id !== $course->id) {
            abort(404);
        }

        $material->load('module');

        // Get or create progress
        $progress = MaterialProgress::firstOrCreate(
            ['user_id' => $user->id, 'material_id' => $material->id],
            ['is_completed' => false, 'watch_time' => 0]
        );

        // Get previous and next materials
        $allMaterials = Material::whereHas('module', function ($query) use ($course) {
                $query->where('course_id', $course->id)->where('is_active', true);
            })
            ->where('is_active', true)
            ->orderBy('module_id')
            ->orderBy('sort_order')
            ->get();

        $currentIndex = $allMaterials->search(function ($item) use ($material) {
            return $item->id === $material->id;
        });

        $prevMaterial = $currentIndex > 0 ? $allMaterials[$currentIndex - 1] : null;
        $nextMaterial = $currentIndex < $allMaterials->count() - 1 ? $allMaterials[$currentIndex + 1] : null;

        return view('participant.courses.material', compact(
            'course', 'material', 'progress', 'enrollment', 'prevMaterial', 'nextMaterial'
        ));
    }

    /**
     * Mark material as completed.
     */
    public function completeMaterial(Request $request, Course $course, Material $material)
    {
        $user = auth()->user();

        // Check enrollment
        $enrollment = $user->enrollments()
            ->where('course_id', $course->id)
            ->first();

        if (!$enrollment) {
            return response()->json(['error' => 'Not enrolled'], 403);
        }

        // Get or create progress
        $progress = MaterialProgress::firstOrCreate(
            ['user_id' => $user->id, 'material_id' => $material->id],
            ['is_completed' => false, 'watch_time' => 0]
        );

        if (!$progress->is_completed) {
            $progress->markAsCompleted();
        }

        // Update enrollment progress
        $enrollment->updateProgress();

        return response()->json([
            'success' => true,
            'progress' => $enrollment->fresh()->progress,
        ]);
    }

    /**
     * Update watch time.
     */
    public function updateWatchTime(Request $request, Course $course, Material $material)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'watch_time' => 'required|integer|min:0',
        ]);

        $progress = MaterialProgress::updateOrCreate(
            ['user_id' => $user->id, 'material_id' => $material->id],
            ['watch_time' => $validated['watch_time']]
        );

        return response()->json(['success' => true]);
    }
}
