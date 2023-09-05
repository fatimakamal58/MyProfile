<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Resum;
use App\Models\WorkExperience;
use App\Models\Education;
use Carbon\Carbon;

class ResumsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // $data['Title'] = "Resum";
        // $date['getResum'] = Resum::all();
        // $date['getRecord'] = WorkExperience::all();
        // dd($date['getResum']);
        return view('backend.resum.index' , 
         ['getRecord'=> WorkExperience::all() ,
          'getResum'=> Resum::all() , 
          'Title'=>"Resum"
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function intro(Request $request)
    {
        if ($request->AddandUpdate == "Add") {
            $insertRecord = new Resum();
         }else{
            $insertRecord =  Resum::find($request->id);
         }
         $request->validate([
            'title' => 'required',
            'intro' => 'required',
         ]);
         
         $insertRecord->title = trim($request->title);
         $insertRecord->intro = trim($request->intro);
         $insertRecord->save();
         
         return redirect()->route('resum.index')->with('success', "Resum successfully Saved!");
    }

    public function create()
    {
     
        return view('backend.resum.create', 
        [
        'getResum'=> Resum::all() , 
        'Title'=>"Resum"
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request);
        $request->validate([
            'resumId' => 'required',
            'companyName' => 'required',
            'jobTitle' => 'required',
            'form' => 'required',
        ]);
         
         $insertRecord = new WorkExperience(); 
         $insertRecord->resumId  = trim($request->resumId );
         $insertRecord->companyName = trim($request->companyName);
         $insertRecord->jobTitle = trim($request->jobTitle);
         $insertRecord->description = trim($request->description);
         $insertRecord->form = trim($request->form);
         if ($request->to != "" || $request->to != null){
            $insertRecord->to = trim($request->to);
         }
         if ($request->upToNow != "" || $request->upToNow != null){
            $insertRecord->upToNow = trim($request->upToNow);
         }
        //  dd($insertRecord);
         $insertRecord->save();
         
         return redirect()->route('resum.index')->with('success', "Work Experience successfully Saved!");
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        return view('backend.resum.edit', 
        [
            'getResum'=> Resum::all() ,
        'getRecord'=> WorkExperience::findOrFail($id) , 
        'Title'=>"Resum"
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $updateRecord = WorkExperience::findOrFail($id); 
        $updateRecord->resumId  = trim($request->resumId );
        $updateRecord->companyName = trim($request->companyName);
        $updateRecord->jobTitle = trim($request->jobTitle);
        $updateRecord->description = trim($request->description);
        $updateRecord->form = trim($request->form);
        if ($request->to != "" || $request->to != null){
            $updateRecord->to = trim($request->to);
         }
        if ($request->upToNow != "" || $request->upToNow != null){
           $updateRecord->upToNow = trim($request->upToNow);
        }
        // dd($updateRecord);
        $updateRecord->save();
        
        return redirect()->route('resum.index')->with('success', "Work Experience successfully Update!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $deleteRecord = WorkExperience::findOrFail($id);
        $deleteRecord ->delete();
        return redirect()->route('resum.index')->withSuccess('Delete Done!');
    }
}
