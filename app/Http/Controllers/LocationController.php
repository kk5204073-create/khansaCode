<?php

namespace App\Http\Controllers;
use App\Models\Location;
use Illuminate\Http\Request;

class LocationController extends Controller
{
      
 public function add(){
    return view('backend.location.add');
 }
 public function index(){
    return view('backend.location.index');
 }
}
