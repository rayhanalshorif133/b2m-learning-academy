<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Yajra\DataTables\Facades\DataTables;

class UserController extends Controller
{
    public function index(Request $request): View|JsonResponse
    {
        if (! $request->ajax()) {
            return view('admin.users.index');
        }

        return DataTables::eloquent(User::query()->with('roles')->select('users.*'))
            ->addIndexColumn()
            ->addColumn('contact', fn (User $user) => $user->email ?? $user->phone)
            ->filterColumn('contact', function ($query, $keyword) {
                $query->where(fn ($q) => $q->where('email', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%"));
            })
            ->orderColumn('contact', 'COALESCE(email, phone) $1')
            ->addColumn('roles', function (User $user) {
                if ($user->roles->isEmpty()) {
                    return '<span class="badge badge-none">—</span>';
                }

                return $user->roles->map(function ($role) {
                    $class = in_array($role->name, ['admin', 'students']) ? $role->name : 'none';

                    return '<span class="badge badge-'.$class.'">'.e($role->name).'</span>';
                })->implode(' ');
            })
            ->editColumn('created_at', fn (User $user) => $user->created_at?->format('d M Y'))
            ->rawColumns(['roles'])
            ->only(['DT_RowIndex', 'name', 'contact', 'roles', 'created_at'])
            ->toJson();
    }
}
