<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\CourseModule;
use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MaterialController extends Controller
{
    /**
     * Show the form for creating a new material.
     */
    public function create(Course $course, CourseModule $module)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        return view('instructor.materials.create', compact('course', 'module'));
    }

    /**
     * Store a newly created material.
     */
    public function store(Request $request, Course $course, CourseModule $module)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $rules = [
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:1000',
            'type' => 'required|in:video,document,link',
            'is_preview' => 'boolean',
        ];

        if ($request->type === 'video') {
            $rules['video_url'] = 'nullable|url';
            $rules['file'] = 'nullable|mimes:mp4,mov,avi|max:512000';
            $rules['video_duration'] = 'nullable|string|max:10';
        } elseif ($request->type === 'document') {
            $rules['file'] = 'required|mimes:pdf,doc,docx,ppt,pptx|max:51200';
        } elseif ($request->type === 'link') {
            $rules['video_url'] = 'required|url';
        }

        $validated = $request->validate($rules);

        $data = [
            'module_id' => $module->id,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'type' => $validated['type'],
            'is_preview' => $request->boolean('is_preview'),
            'is_active' => true,
            'sort_order' => $module->materials()->count(),
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $data['file_path'] = $file->store('materials', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        if ($request->type === 'video' || $request->type === 'link') {
            $data['video_url'] = $validated['video_url'] ?? null;
            $data['video_duration'] = $validated['video_duration'] ?? null;
        }

        Material::create($data);

        return redirect()->route('instructor.courses.edit', $course)
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified material.
     */
    public function edit(Course $course, CourseModule $module, Material $material)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        return view('instructor.materials.edit', compact('course', 'module', 'material'));
    }

    /**
     * Update the specified material.
     */
    public function update(Request $request, Course $course, CourseModule $module, Material $material)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $rules = [
            'title' => 'required|string|max:200',
            'description' => 'nullable|string|max:1000',
            'is_preview' => 'boolean',
            'is_active' => 'boolean',
        ];

        if ($material->type === 'video') {
            $rules['video_url'] = 'nullable|url';
            $rules['file'] = 'nullable|mimes:mp4,mov,avi|max:512000';
            $rules['video_duration'] = 'nullable|string|max:10';
        } elseif ($material->type === 'document') {
            $rules['file'] = 'nullable|mimes:pdf,doc,docx,ppt,pptx|max:51200';
        } elseif ($material->type === 'link') {
            $rules['video_url'] = 'required|url';
        }

        $validated = $request->validate($rules);

        $data = [
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'is_preview' => $request->boolean('is_preview'),
            'is_active' => $request->boolean('is_active', true),
        ];

        if ($request->hasFile('file')) {
            // Delete old file
            if ($material->file_path) {
                Storage::disk('public')->delete($material->file_path);
            }

            $file = $request->file('file');
            $data['file_path'] = $file->store('materials', 'public');
            $data['file_name'] = $file->getClientOriginalName();
            $data['file_size'] = $file->getSize();
        }

        if ($material->type === 'video' || $material->type === 'link') {
            $data['video_url'] = $validated['video_url'] ?? null;
            $data['video_duration'] = $validated['video_duration'] ?? null;
        }

        $material->update($data);

        return redirect()->route('instructor.courses.edit', $course)
            ->with('success', 'Materi berhasil diperbarui.');
    }

    /**
     * Remove the specified material.
     */
    public function destroy(Course $course, CourseModule $module, Material $material)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        // Delete file
        if ($material->file_path) {
            Storage::disk('public')->delete($material->file_path);
        }

        $material->delete();

        return redirect()->route('instructor.courses.edit', $course)
            ->with('success', 'Materi berhasil dihapus.');
    }

    /**
     * Reorder materials.
     */
    public function reorder(Request $request, Course $course, CourseModule $module)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'materials' => 'required|array',
            'materials.*' => 'exists:materials,id',
        ]);

        foreach ($validated['materials'] as $index => $materialId) {
            Material::where('id', $materialId)
                ->where('module_id', $module->id)
                ->update(['sort_order' => $index]);
        }

        return response()->json(['success' => true]);
    }
}
