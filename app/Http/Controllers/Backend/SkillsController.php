<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Skill;

class SkillsController extends Controller
{
    public function index()
    {
        $data['Title'] = "Skills";
        $data['getskills'] = Skill::all();
        return view('backend.skill.index' , $data);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $insertRecordIsExists = Skill::where('name', '=', $request->name)->first();
            if ($insertRecordIsExists === null) {
            
                $insertRecord = new Skill();
                $insertRecord->name = trim($request->name);
                $insertRecord->percent = trim($request->percent);
                $insertRecord->save();
                return redirect()->route('skills.index')->with('success', "Skill successfully Saved!");
            }
            else
                return redirect()->route('skills.index')->with('erorr', "Skill Name is Exists !!");
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
        ]);
        $_id = $request->input('id');
        $updateRecord = Skill::findOrFail($_id);
        $updateRecord->name = trim($request->name);
        $updateRecord->percent = trim($request->percent);
        $updateRecord->update();

        return redirect()->route('skills.index')->with('success', "Skill successfully Update !");
    }
    
    public function destroy(string $id)
    {
        $deleteRecord = Skill::findOrFail($id);
        $deleteRecord ->delete();
        return redirect()->route('skills.index')->withSuccess('Delete Done!');
    }
}
