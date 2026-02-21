<?php

namespace App\Http\Middleware;

use App\Models\Course;
use App\Models\Enrollment;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckCourseAccess
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Get course from route parameter
        $course = $request->route('course');
        
        if ($course instanceof Course) {
            $courseId = $course->id;
        } else {
            $courseId = $course;
        }

        // Check if user has active enrollment
        $hasAccess = Enrollment::where('user_id', $request->user()->id)
            ->where('course_id', $courseId)
            ->where('status', '!=', 'expired')
            ->exists();

        // Admin and instructor can access any course
        if ($request->user()->isAdmin() || $request->user()->isInstructor()) {
            $hasAccess = true;
        }

        if (!$hasAccess) {
            return redirect()->route('courses.show', $courseId)
                ->with('error', 'Anda belum memiliki akses ke course ini. Silakan berlangganan terlebih dahulu.');
        }

        return $next($request);
    }
}
