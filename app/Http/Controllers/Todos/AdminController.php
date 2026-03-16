<?php

namespace App\Http\Controllers\Todos;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Todos\User;

class AdminController extends Controller
{
    public function index() {
        return view('admin.dashboard');
    }

    public function users() {
        return view('admin.users_view');
    }

    public function users_add() {
        return view('admin.users_add');
    }

    public function departments() {
        return view('admin.departments_view');
    }

    public function departments_add() {
        $ict = User::get_ict_users();

        return view('admin.departments_add', compact('ict'));
    }

    public function departments_store(Request $request) {
        $department = $request->only('department_name', 'department_code', 'department_head');
        return json_encode($department);
    }

    public function tasks() {
        return view('admin.tasks_view');
    }
}
