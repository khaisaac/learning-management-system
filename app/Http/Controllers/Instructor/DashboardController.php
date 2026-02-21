<?php

namespace App\Http\Controllers\Instructor;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    /**
     * Show instructor dashboard.
     */
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_courses' => $user->instructorCourses()->count(),
            'published_courses' => $user->instructorCourses()->published()->count(),
            'draft_courses' => $user->instructorCourses()->where('status', 'draft')->count(),
            'total_students' => Enrollment::whereHas('course', function ($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })->distinct('user_id')->count('user_id'),
            'total_revenue' => $user->instructorCourses()
                ->withSum(['transactions as revenue' => function ($query) {
                    $query->where('status', 'success');
                }], 'total')
                ->get()
                ->sum('revenue'),
        ];

        $courses = $user->instructorCourses()
            ->withCount('enrollments')
            ->latest()
            ->take(5)
            ->get();

        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->whereHas('course', function ($query) use ($user) {
                $query->where('instructor_id', $user->id);
            })
            ->latest()
            ->take(10)
            ->get();

        return view('instructor.dashboard', compact('stats', 'courses', 'recentEnrollments'));
    }
}
