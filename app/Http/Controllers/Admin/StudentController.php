<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class StudentController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if (! $request->ajax()) {
            return view('admin.students.index');
        }

        return DataTables::eloquent(User::role('students')->with('courses:id,title')->select('users.*'))
            ->addIndexColumn()
            ->editColumn('phone', fn (User $user) => $user->phone ?? '—')
            ->addColumn('verified', fn (User $user) => $user->is_demo
                ? '<span class="badge badge-no">ডেমো</span>'
                : ($user->phone_verified_at
                ? '<span class="badge badge-ok">যাচাইকৃত</span>'
                : '<span class="badge badge-no">না</span>'))
            ->addColumn('courses', fn (User $user) => $user->courses->isEmpty()
                ? '<span class="badge badge-no">—</span>'
                : $user->courses->map(fn ($c) => '<span class="badge badge-students">'.e($c->title).'</span>')->implode(' '))
            ->editColumn('created_at', fn (User $user) => $user->created_at?->format('d M Y, h:i A'))
            ->rawColumns(['verified', 'courses'])
            ->only(['DT_RowIndex', 'name', 'phone', 'verified', 'courses', 'created_at'])
            ->toJson();
    }
}
