<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class EnrollmentController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if (! $request->ajax()) {
            return view('admin.enrollments.index');
        }

        $searching = filled($request->input('search.value'))
            || collect($request->input('columns', []))->contains(fn ($c) => filled($c['search']['value'] ?? null));

        // ~360k rows: without a search, STRAIGHT_JOIN makes MySQL read enrollments first, so
        // "newest first" uses the created_at index (ms instead of ~2s). With a search it would
        // scan that whole index for rare matches, so the normal join is used then.
        $first = $searching ? 'enrollments.id' : DB::raw('STRAIGHT_JOIN enrollments.id');

        $query = DB::table('enrollments')
            ->join('users', 'users.id', '=', 'enrollments.user_id')
            ->join('courses', 'courses.id', '=', 'enrollments.course_id')
            ->select([
                $first,
                'users.name as student_name',
                'users.phone as student_phone',
                'courses.title as course_title',
                'enrollments.created_at',
            ]);

        // Every enrollment joins (foreign keys), so the total is a plain row count, and
        // without a search the filtered count is the same: skip yajra's slow join counts.
        $total = DB::table('enrollments')->count();
        $table = DataTables::query($query)->setTotalRecords($total);
        if (! $searching) {
            $table->setFilteredRecords($total);
        }

        return $table
            ->addIndexColumn()
            ->filterColumn('student_name', fn ($q, $k) => $q->where('users.name', 'like', "%{$k}%"))
            ->filterColumn('student_phone', fn ($q, $k) => $q->where('users.phone', 'like', "%{$k}%"))
            ->filterColumn('course_title', fn ($q, $k) => $q->where('courses.title', 'like', "%{$k}%"))
            ->orderColumn('student_name', 'users.name $1')
            ->orderColumn('student_phone', 'users.phone $1')
            ->orderColumn('course_title', 'courses.title $1')
            ->orderColumn('created_at', 'enrollments.created_at $1')
            ->editColumn('created_at', fn ($row) => Carbon::parse($row->created_at)->format('d M Y, h:i A'))
            ->only(['DT_RowIndex', 'student_name', 'student_phone', 'course_title', 'created_at'])
            ->toJson();
    }
}
