<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Course;
use App\Models\Transaction;
use App\Models\User;

class DashboardController extends Controller
{
    /**
     * Show admin dashboard.
     */
    public function index()
    {
        $stats = [
            'total_courses' => Course::count(),
            'published_courses' => Course::published()->count(),
            'total_categories' => Category::count(),
            'total_instructors' => User::instructors()->count(),
            'total_participants' => User::participants()->count(),
            'total_transactions' => Transaction::count(),
            'successful_transactions' => Transaction::success()->count(),
            'pending_transactions' => Transaction::pending()->count(),
            'total_revenue' => Transaction::success()->sum('total'),
            'total_certificates' => Certificate::count(),
        ];

        $recentTransactions = Transaction::with(['user', 'course'])
            ->latest()
            ->take(10)
            ->get();

        $recentUsers = User::with('role')
            ->latest()
            ->take(10)
            ->get();

        $popularCourses = Course::withCount('enrollments')
            ->orderBy('enrollments_count', 'desc')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentTransactions', 'recentUsers', 'popularCourses'));
    }
}
