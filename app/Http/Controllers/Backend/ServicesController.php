<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class ServicesController extends Controller
{
    public function index()
    {
        $data['Title'] = "Services";
        $data['getRecords'] = Service::all();
         return view('backend.services.index' , $data);
    }

    public function store(Request $request)
    {
        $insertRecord = new Service();
        $insertRecord->title = $request->title;
        $insertRecord->icon = $request->icon;
        $insertRecord->description = $request->description;
        $insertRecord->save();
        return redirect()->route('services.index')->with('success', "Service successfully Saved!");
    }

    public function update(Request $request, string $id)
    {
        $_id = $request->id;
        $updateRecord = Service::findOrFail($_id);
        $updateRecord->title = $request->title;
        $updateRecord->icon = $request->icon;
        $updateRecord->description = $request->description;
        $updateRecord->save();
        return redirect()->route('services.index')->with('success', "Service successfully Update!");
    }

    public function destroy(string $id)
    {
        $deleteRecord = Service::findOrFail($id);
        $deleteRecord ->delete();
        return redirect()->route('services.index')->withSuccess('Delete Done!');
    }
}
