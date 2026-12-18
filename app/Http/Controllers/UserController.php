<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.users.index', [
            'users' => User::all()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $userId = Auth::user()->id;

        if ($userId == $id) {
            return view('user.show', [
                'user' => User::find($id)
            ]);
        } else {
            return redirect()->route('home');
        }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        $user = User::find($id);
        $roles = \Spatie\Permission\Models\Role::all();
        // dd($roles);

        $userRoles = $user->roles;
        return view('admin.users.edit', [
            'departments' => Department::all(),
            'user' => $user,
            'userRoles' => $userRoles,
            'roles' => $roles
        ]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'department_id' => $request->department,
            'cabinet_number' => $request->cabinet_number,
            'mobile_phone' => $request->mobile_phone,
            'inner_phone' => $request->inner_phone
        ]);
        $user->syncRoles($request->roles);
        if ($request->is_boss) {
            // Если пользователь был боссом в другом отделе — снимаем его оттуда
            Department::where('is_boss', $user->id) // замените 'boss_id' на ваше имя колонки
                ->where('id', '!=', $request->department)
                ->update(['is_boss' => null]);
            $dep = Department::findOrFail($request->department);
            $dep->boss()->associate($user);
            $dep->save();
        } else {
            Department::where('is_boss', $user->id)
                ->update(['is_boss' => null]);
        }
        return redirect()->route('users.index')->with('success', 'Данные пользователя успешно изменены');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $user = User::find($id);
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Сотрудник успешно удален');
    }

    public function showDepartmentUsers()
    {
        $currentUser = auth()->user();
        if($currentUser->department->is_boss === auth()->id()){

            $department = Department::find($currentUser->department->id);
            $users = User::where('department_id', $currentUser->department->id)->get();
            return view('user.department-users', [
                'users' => $users,
                'department' => $department
            ]);
        } else {
            return redirect()->route('home');
        }
    }
}
