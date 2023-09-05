<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Education;
use App\Models\Resum;

class EducationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.resum.education.index' , 
         ['getRecord'=> Education::all() ,
          'Title'=>"Resum - Education"
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['Title'] = "Education";
        $data['getResum'] = Resum::all();
        return view('backend.resum.education.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        
        // $request->validate([
        //     'resumId ' => 'required',
        //     'universityName ' => 'required',
        //     'collageName ' => 'required',
        //     'degree ' => 'required',
        //     'description ' => 'required',
        //     'form ' => 'required',
        // ]);
        
        $insertRecord = new Education();
        $insertRecord->resumId = $request->resumId;
        $insertRecord->universityName = $request->universityName;
        $insertRecord->collageName = $request->collageName;
        $insertRecord->degree = $request->degree;
        $insertRecord->description = $request->description;
        $insertRecord->form = $request->form;
        $insertRecord->to = $request->to ? $request->to : "";
        $insertRecord->upToNow = $request->upToNow ?? 0;
        $insertRecord->save();
        return redirect()->route('education.index')->with('success', "Education info successfully Saved!");

    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
       
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $data['Title'] = "Education";
        $data['getRecord'] = Education::findOrFail($id);
        return view('backend.resum.education.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $updateRecord = Education::findOrFail($id);
        $updateRecord->resumId = $request->resumId;
        $updateRecord->universityName = $request->universityName;
        $updateRecord->collageName = $request->collageName;
        $updateRecord->degree = $request->degree;
        $updateRecord->description = $request->description;
        $updateRecord->form = $request->form;
        $updateRecord->to = $request->to ? $request->to : "";
        $updateRecord->upToNow = $request->upToNow ?? 0;
        $updateRecord->update();
        return redirect()->route('education.index')->with('success', "Education info successfully Update!");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    { $deleteRecord = Education::findOrFail($id);
        $deleteRecord ->delete();
        return redirect()->route('education.index')->withSuccess('Delete Done!');
    }
}
