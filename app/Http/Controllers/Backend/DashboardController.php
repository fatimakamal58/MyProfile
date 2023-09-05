<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\HomeIntro;
use App\Models\HomeAbout;
use App\Models\Skill;
use Str;

class DashboardController extends Controller
{
       //Show Dashboard Page in Admin Panel
         public function dashboard(Request $request){
            $data['Title'] = "Dashboard";
            return view('backend.dashboard.index', $data);
      }
      //Show Home Page in Admin Panel
      public function home(Request $request){
         $data['Title'] = "Home";
         $data['getrecord'] = HomeIntro::all();
         return view('backend.home.index', $data);
      }
      //Store and Update data for Home Page in Admin Panel
      public function home_store(Request $request){
         //dd($request->all()); to dupage data
         if ($request->AddandUpdate == "Add") {
            $insertRecord = new HomeIntro();
         }else{
            $insertRecord =  HomeIntro::find($request->id);
         }
         $request->validate([
            'name' => 'required',
            'jobTitel' => 'required',
            'position' => 'required ',
         ]);
         
         $insertRecord->name = trim($request->name);
         $insertRecord->jobTitel = trim($request->jobTitel);
         $insertRecord->position = trim($request->position);
         $insertRecord->save();
         
         return redirect()->back()->with('success', "Home Intro successfully Saved!");

      }
      //Show About Page in Admin Panel
      public function about(Request $request){
         $data['getrecord'] = HomeAbout::all();
         return view('backend.about.index' , $data);
      }

      //Store and Update data for About Page in Admin Panel
      public function about_store(Request $request){
         //dd($request->all()); to dupage data
         if ($request->AddandUpdate == "Add") {
            $insertRecord = new HomeAbout();
         }else{
            $insertRecord =  HomeAbout::find($request->id);
         }
         $request->validate([
            'fullName' => 'required',
            'birthDate' => 'required ',
            'job' => 'required',
         ]);
         
         $insertRecord->fullName = trim($request->fullName);
         $insertRecord->birthDate = trim($request->birthDate);
         $insertRecord->job = trim($request->job);
         $insertRecord->website = trim($request->website);
         $insertRecord->email = trim($request->email);
         $insertRecord->description = trim($request->description);
         $insertRecord->profileInfo = trim($request->profileInfo);
         $insertRecord->skillsInfo = trim($request->skillsInfo);
         //Save file data
         //################################################
         if(!empty($request->file('profileImage'))){
            if(!empty($insertRecord->profileImage) && file_exists('public/images/'. $insertRecord->profileImage)){
            unlink('public/images'.$insertRecord->profileImage);}
            
            $file        = $request->file('profileImage');
            $randomeStr  = Str::random(30);
            $filename    = $randomeStr . '.' . $file->
                getClientOriginalExtension();
            $file->move('public/images',$filename);
            $insertRecord->profileImage = $filename;
         }
         $insertRecord->save();
         
         return redirect()->back()->with('success', "About Info successfully Saved!");

      }
     

}
