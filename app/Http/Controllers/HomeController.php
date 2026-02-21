<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Course;

class HomeController extends Controller
{
    /**
     * Show the landing page.
     */
    public function index()
    {
        $featuredCourses = Course::with(['category', 'instructor'])
            ->published()
            ->featured()
            ->take(6)
            ->get();

        $categories = Category::active()
            ->withCount(['courses' => function ($query) {
                $query->where('status', 'published');
            }])
            ->ordered()
            ->get();

        $latestCourses = Course::with(['category', 'instructor'])
            ->published()
            ->latest()
            ->take(8)
            ->get();

        return view('home', compact('featuredCourses', 'categories', 'latestCourses'));
    }

    /**
     * Show about page.
     */
    public function about()
    {
        return view('about');
    }

    /**
     * Show contact page.
     */
    public function contact()
    {
        return view('contact');
    }
}
