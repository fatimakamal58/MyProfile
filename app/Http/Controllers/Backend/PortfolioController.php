<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\PortfolioContent;
use App\Models\Portfolio;
use Illuminate\Http\Request;
use Str;

class PortfolioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data['Title'] = "Portfolio";
        $data['getrecord'] = PortfolioContent::with('portfolio')->get();
        $data['getPortfolio'] = Portfolio::all();
        // dd($data['getrecord']);
        return view('backend.portfolio.index', $data);
    }
    
    public function intro(Request $request)
    {
        // dd($request->all());
        if ($request->AddandUpdate == "Add") {
            $insertRecord = new Portfolio();
         }else{
            $insertRecord =  Portfolio::find($request->id);
         }
         $request->validate([
            'portfolioName' => 'required',
            'portfolioIntro' => 'required',
         ]);
         
         $insertRecord->portfolioName = trim($request->portfolioName);
         $insertRecord->portfolioIntro = trim($request->portfolioIntro);
         $insertRecord->save();
         
         return redirect()->route('portfolio.index')->with('success', "Portfolio successfully Saved!");
    }


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $data['Title'] = "Portfolio";
        $data['getPortfolio'] = Portfolio::all();
        return view('backend.portfolio.create', $data);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'portfolioImage' => 'required',
            'titel' => 'required',
            'description' => 'required',
         ]);
         $insertRecord = new PortfolioContent(); 
         $insertRecord->portfolioId  = trim($request->portfolioId );
         $insertRecord->titel = trim($request->titel);
         $insertRecord->type = trim($request->type);
         $insertRecord->description = trim($request->description);
         $insertRecord->link = trim($request->link);
         //Save file data
         //################################################
         if(!empty($insertRecord->portfolioImage) && file_exists('public/images/portfolio/'. $insertRecord->portfolioImage)){
            unlink('public/images/portfolio'.$insertRecord->portfolioImage);}
            
            $file        = $request->file('portfolioImage');
            $randomeStr  = Str::random(30);
            $filename    = $randomeStr . '.' . $file->
                getClientOriginalExtension();
            $file->move('public/images/portfolio',$filename);
            $insertRecord->portfolioImage = $filename;
         $insertRecord->save();
         
         return redirect()->route('portfolio.index')->with('success', "Portfolio successfully Saved!");
    }

    /**
     * Display the specified resource.
     */
    public function show(PortfolioContent $portfolioContent)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
      
        // dd($_id);
        $data['Title'] = "Portfolio";
        $data['getPortfolio'] = Portfolio::all();
        $data['getPortfolioContent'] = PortfolioContent::findOrFail($id);
        // dd($data['getPortfolioContent']);
        return view('backend.portfolio.edit', $data);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $portfolioContent)
    {
        $updateRecord = PortfolioContent::findOrFail($portfolioContent);
        $updateRecord->portfolioId = trim($request->portfolioId) ?? $updateRecord->portfolioId;
        $updateRecord->titel = trim($request->titel) ?? $updateRecord->titel;
        $updateRecord->type = trim($request->type) ?? $updateRecord->type;
        $updateRecord->description = trim($request->description) ?? $updateRecord->description;
        $updateRecord->link = trim($request->link) ?? $updateRecord->link;
        if(!empty($request->file('portfolioImage'))){
            if(!empty($updateRecord->portfolioImage) && file_exists('public/images/portfolio/'. $updateRecord->portfolioImage)){
            unlink('public/images/portfolio'.$updateRecord->portfolioImage);}
            
            $file        = $request->file('portfolioImage');
            $randomeStr  = Str::random(30);
            $filename    = $randomeStr . '.' . $file->
                getClientOriginalExtension();
            $file->move('public/images/portfolio',$filename);
            $updateRecord->portfolioImage = $filename;
         }
        $updateRecord->update();

        return redirect()->route('portfolio.index')->with('success', "Portfolio successfully Update !");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $portfolioContent)
    {
        $deleteRecord = PortfolioContent::findOrFail($portfolioContent->id);
        $deleteRecord ->delete();
        return redirect()->route('portfolio.index')->withSuccess('Delete Done!');
    }
}
