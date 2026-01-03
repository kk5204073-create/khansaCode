<?php

namespace App\Http\Controllers\Auth;
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Role;
class AuthContoller extends Controller
{
     public function register(Request $request)
    {
        // user create logic yahan hoga (assumed already present)

        // Assign default role 'user'
        $role = Role::where('name', 'user')->first();

        if ($role) {
            $user->roles()->attach($role);
            $user->current_role = $role->name;
            $user->save();
        }

        Auth::login($user);

        return redirect()->route('dashboard');
         }

    public function logout(Request $request)
    {
        Auth::logout();
        return redirect()->route('login');
    }
}
