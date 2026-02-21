<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Display a listing of instructor's courses.
     */
    public function index(Request $request)
    {
        $user = auth()->user();

        $query = $user->instructorCourses()->with('category');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        $courses = $query->latest()->paginate(10)->withQueryString();

        return view('instructor.courses.index', compact('courses'));
    }

    /**
     * Show the form for creating a new course.
     */
    public function create()
    {
        $categories = Category::active()->ordered()->get();

        return view('instructor.courses.create', compact('categories'));
    }

    /**
     * Store a newly created course.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200|unique:courses,title',
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'preview_video' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'duration_hours' => 'nullable|integer|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'requirements' => 'nullable|array',
            'what_you_learn' => 'nullable|array',
        ]);

        $validated['instructor_id'] = auth()->id();
        $validated['slug'] = Str::slug($validated['title']);
        $validated['status'] = 'draft';

        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('courses', 'public');
        }

        $course = Course::create($validated);

        return redirect()->route('instructor.courses.edit', $course)
            ->with('success', 'Course berhasil dibuat. Silakan tambahkan modul dan materi.');
    }

    /**
     * Display the specified course.
     */
    public function show(Course $course)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $course->load([
            'category',
            'modules.materials',
            'enrollments.user',
        ]);

        return view('instructor.courses.show', compact('course'));
    }

    /**
     * Show the form for editing the specified course.
     */
    public function edit(Course $course)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $categories = Category::active()->ordered()->get();
        $course->load('modules.materials');

        return view('instructor.courses.edit', compact('course', 'categories'));
    }

    /**
     * Update the specified course.
     */
    public function update(Request $request, Course $course)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:200|unique:courses,title,' . $course->id,
            'short_description' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'preview_video' => 'nullable|string|max:255',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'duration_hours' => 'nullable|integer|min:0',
            'level' => 'required|in:beginner,intermediate,advanced',
            'requirements' => 'nullable|array',
            'what_you_learn' => 'nullable|array',
            'status' => 'nullable|in:draft,published',
        ]);

        $validated['slug'] = Str::slug($validated['title']);

        if ($request->hasFile('thumbnail')) {
            if ($course->thumbnail) {
                Storage::disk('public')->delete($course->thumbnail);
            }
            $validated['thumbnail'] = $request->file('thumbnail')->store('courses', 'public');
        }

        if (($validated['status'] ?? $course->status) === 'published' && !$course->published_at) {
            $validated['published_at'] = now();
        }

        $course->update($validated);

        return redirect()->route('instructor.courses.edit', $course)
            ->with('success', 'Course berhasil diperbarui.');
    }

    /**
     * Publish a course.
     */
    public function publish(Course $course)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        // Check if course has modules and materials
        if ($course->modules()->count() === 0) {
            return back()->with('error', 'Course harus memiliki minimal 1 modul untuk dipublikasikan.');
        }

        $course->update([
            'status' => 'published',
            'published_at' => $course->published_at ?? now(),
        ]);

        return back()->with('success', 'Course berhasil dipublikasikan.');
    }

    /**
     * Unpublish a course.
     */
    public function unpublish(Course $course)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $course->update(['status' => 'draft']);

        return back()->with('success', 'Course berhasil di-draft.');
    }

    /**
     * Display participants of a course.
     */
    public function participants(Course $course)
    {
        // Ensure instructor owns this course
        if ($course->instructor_id !== auth()->id()) {
            abort(403);
        }

        $enrollments = $course->enrollments()
            ->with('user')
            ->latest('enrolled_at')
            ->paginate(20);

        return view('instructor.courses.participants', compact('course', 'enrollments'));
    }
}
