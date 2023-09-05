<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Stat;

class StatsController extends Controller
{
    
    public function index()
    {
        return view('backend.stats.index' , 
        [
            'getRecords' => Stat::all(),
            'Title' => 'Stats'
        ]);
    }

    public function store(Request $request)
    {
        $insertRecord = new Stat();
        $insertRecord->title = $request->title;
        $insertRecord->icon = $request->icon;
        $insertRecord->countNumber = $request->countNumber;
        $insertRecord->save();
        return redirect()->route('stats.index')->with('success', "Stats successfully Saved !");
    }

    
    public function update(Request $request, string $id)
    {
        $_id = $request->id;
        $updateRecord = Stat::findOrFail($_id);
        $updateRecord->title = $request->title;
        $updateRecord->icon = $request->icon;
        $updateRecord->countNumber = $request->countNumber;
        $updateRecord->update();
        return redirect()->route('stats.index')->with('success', "Stats successfully Update !");
    }

   
    public function destroy(string $id)
    {
        $deleteRecord = Stat::findOrFail($id);
        $deleteRecord->delete();
        return redirect()->route('stats.index')->with('success', "Delete Record Done !");
    }
}
