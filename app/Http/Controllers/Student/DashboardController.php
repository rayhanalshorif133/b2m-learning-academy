<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('student.dashboard', [
            'myCourses' => $request->user()->courses()->withCount('activeVideos')->orderByPivot('created_at', 'desc')->get(),
            'totalCourses' => Course::active()->count(),
        ]);
    }
}
