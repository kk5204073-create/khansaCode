<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role; 
class DashboardController extends Controller
{
     public function index() { 
        return view('dashboard'); 
    } 
  
    public function switchRole(Request $request) { 
        $request->validate([ 
            'role' => 'required' 
        ]); 
  
        if (!auth()->user()->hasRole($request->role)) { 
            abort(403); 
        } 
  
        auth()->user()->update([ 
            'current_role' => $request->role 
        ]);
        return redirect()->back()->with('success','Role switched'); 
}
}
