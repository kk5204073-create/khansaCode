<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BannerModel;
class BannerController extends Controller
{
    public function index()
    {
        $banners= BannerModel :: all();
        return view('backend.banner.index', compact('banners'));
    }
    
 public function add(){
    return view('backend.banner.add');
 }
 

 public function edit($id){
    $banners = BannerModel :: findOrfail($id);
    return view('backend.banner.edit', compact('banners'));
 }

    public function store(Request $request)
    { 
        $request->validate([     
            'Name' =>'required|string|max:255',
            'Email'=>'required|string',
            'Phone'=>'required | string|max:255',
            ]);

            $banner = new BannerModel();
            $banner->Name=$request->input('Name');
              $banner->Email=$request->input('Email');
               $banner->Phone=$request->input('Phone');
              $banner->save();
              return redirect()->route('banner.index');
    } 

    public function destroy($id){
        $banner = BannerModel::findOrFail($id);
        $banner-> delete();
        return redirect()->route('banner.index')->with('success', 'Banner deleted successfully');
    } 

        public function update(Request $request, $id){
            $request-> validate([     
            'Name' =>'required|string|max:255',
            'Email'=>'required|string',
            'Phone'=>'required | string|max:255',
            ]);

            $banner = BannerModel:: findOrfail($id);  
            $banner -> update([
                'Name'=> $request-> Name,
                'Email'=>$requestt->Email,
               'Phone'=>$requestt->Phone,
            ]);
            return redirct()->route ('banner.index');
        }
    }
        
        
        


    

    