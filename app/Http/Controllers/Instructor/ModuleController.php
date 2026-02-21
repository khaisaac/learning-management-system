<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreModuleRequest;
use App\Models\Course;
use App\Models\CourseModule;
use Illuminate\Http\Request;

class ModuleController extends Controller
{
    /**
     * Store a newly created module.
     */
    public function store(Request $request, Course $course)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
        ]);

        $validated['course_id'] = $course->id;
        $validated['sort_order'] = $course->modules()->count();
        $validated['is_active'] = true;

        CourseModule::create($validated);

        return redirect()->route('instructor.courses.edit', $course)
            ->with('success', 'Modul berhasil ditambahkan.');
    }

    /**
     * Update the specified module.
     */
    public function update(Request $request, Course $course, CourseModule $module)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        // Ensure module belongs to course
        if ($module->course_id !== $course->id) {
            abort(403);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ]);

        $module->update($validated);

        return redirect()->route('instructor.courses.edit', $course)
            ->with('success', 'Modul berhasil diperbarui.');
    }

    /**
     * Remove the specified module.
     */
    public function destroy(Course $course, CourseModule $module)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        // Ensure module belongs to course
        if ($module->course_id !== $course->id) {
            abort(403);
        }

        // Delete all materials in this module
        foreach ($module->materials as $material) {
            if ($material->file_path) {
                \Storage::disk('public')->delete($material->file_path);
            }
            $material->delete();
        }

        $module->delete();

        return redirect()->route('instructor.courses.edit', $course)
            ->with('success', 'Modul berhasil dihapus.');
    }

    /**
     * Reorder modules.
     */
    public function reorder(Request $request, Course $course)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'modules' => 'required|array',
            'modules.*' => 'exists:course_modules,id',
        ]);

        foreach ($validated['modules'] as $index => $moduleId) {
            CourseModule::where('id', $moduleId)
                ->where('course_id', $course->id)
                ->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
