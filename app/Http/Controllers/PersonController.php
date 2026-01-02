<?php

namespace App\Http\Controllers;
use App\Models\Person;
use Illuminate\Http\Request;

class PersonController extends Controller
{
    
 public function add()
    {
      $persons = Person::all();
      return view ('backend.person.add',compact('persons'));
    }

  public function index()
    {
      $persons = Person::all();
      return view ('backend.person.index',compact('persons'));
    }

 public function store(Request $request)
{ 
    $request->validate([
        'name' => 'required|string|max:255',
        'fathername' => 'required|string',
        'location' => 'required|string',
       
    ]);

    $person = new Person();
$person->Name = $request->name;
$person->FatherName = $request->fathername;
$person->Location = $request->location;
$person->save();

    return redirect()->route('person.index');
}

}
