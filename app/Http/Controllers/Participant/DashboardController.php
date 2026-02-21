<?php

namespace App\Http\Controllers\Participant;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    /**
     * Show participant dashboard.
     */
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_courses' => $user->enrollments()->count(),
            'active_courses' => $user->enrollments()->active()->count(),
            'completed_courses' => $user->enrollments()->completed()->count(),
            'total_certificates' => $user->certificates()->count(),
        ];

        $activeCourses = $user->enrollments()
            ->with('course.category')
            ->active()
            ->latest('enrolled_at')
            ->take(4)
            ->get();

        $recentCertificates = $user->certificates()
            ->with('course')
            ->latest()
            ->take(3)
            ->get();

        return view('participant.dashboard', compact('stats', 'activeCourses', 'recentCertificates'));
    }
}
