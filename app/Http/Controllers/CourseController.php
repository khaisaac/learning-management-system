<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;
use Illuminate\Http\Request;

class CourseController extends Controller
{
    /**
     * Display course catalog.
     */
    public function index(Request $request)
    {
        $query = Course::with(['category', 'instructor'])
            ->published();

        // Filter by category
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Filter by level
        if ($request->filled('level')) {
            $query->where('level', $request->level);
        }

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'price_low':
                $query->orderByRaw('COALESCE(discount_price, price) ASC');
                break;
            case 'price_high':
                $query->orderByRaw('COALESCE(discount_price, price) DESC');
                break;
            case 'popular':
                $query->withCount('enrollments')->orderBy('enrollments_count', 'desc');
                break;
            default:
                $query->latest();
        }

        $courses = $query->paginate(12)->withQueryString();
        $categories = Category::active()->ordered()->get();

        return view('courses.index', compact('courses', 'categories'));
    }

    /**
     * Display course detail.
     */
    public function show(Course $course)
    {
        // Only show published courses to public
        if ($course->status !== 'published') {
            abort(404);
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

        $relatedCourses = Course::with(['category', 'instructor'])
            ->published()
            ->where('id', '!=', $course->id)
            ->where('category_id', $course->category_id)
            ->take(4)
            ->get();

        $isEnrolled = false;
        $enrollment = null;
        
        if (auth()->check()) {
            $enrollment = auth()->user()->enrollments()
                ->where('course_id', $course->id)
                ->first();
            $isEnrolled = $enrollment !== null;
        }

        return view('courses.show', compact('course', 'relatedCourses', 'isEnrolled', 'enrollment'));
    }

    /**
     * Subscribe to course (redirect to checkout).
     */
    public function subscribe(Course $course)
    {
        if (!auth()->check()) {
            session(['intended_course' => $course->id]);
            return redirect()->route('login')
                ->with('info', 'Silakan login terlebih dahulu untuk berlangganan course.');
        }

        // Check if already enrolled
        if (auth()->user()->isEnrolledIn($course)) {
            return redirect()->route('participant.courses.learn', $course)
                ->with('info', 'Anda sudah terdaftar di course ini.');
        }

        return redirect()->route('checkout.show', $course);
    }
}
