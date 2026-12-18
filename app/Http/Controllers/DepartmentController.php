<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class DepartmentController extends Controller
{
    public function changeDeputy(Request $request, Department $department, $deputy_id)
    {
        $currentUser = auth()->user();
        if ($currentUser->boss && $currentUser->id == $department->is_boss) {
            if ($request->is_deputy) {
                $department->is_deputy = $deputy_id;
                $department->save();
                return redirect()->back()->with('success', 'Заместитель установлен');
            } else {
                $department->is_deputy = null;
                $department->save();
                return redirect()->back()->with('success', 'Заместитель удален');
            }
        }
    }
}
