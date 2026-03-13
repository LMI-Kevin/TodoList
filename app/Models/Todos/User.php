<?php

namespace App\Models\Todos;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = ['username', 'email', 'password', 'department_id'];

    public function get_all_users() {
        return static::all();
    }

    public static function get_ict_users() {
        return static::where('department_id', 1)->get();
    }
}
