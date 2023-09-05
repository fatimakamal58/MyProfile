<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Contact;
use App\Models\Message;
use App\Mail\ContactMail;
use Mail;
class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('backend.contact.index' , [
            'getrecord' => Contact::all(),
            'Title' => "Contact",
         ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Mail::to('fatima.kamal5819@gmail.com')->send(new ContactMail($request));
        return redirect()->route('home','#contact')->with('success','Your message was sent, thank you!');
    }

    public function contact_store(Request $request)
    {
        if ($request->AddandUpdate == 'Add') {
            $insertRecord = new Contact();
        }
        else {
            $insertRecord = Contact::findOrFail($request->id);
        }
        $insertRecord->title = $request->title;
        $insertRecord->intro = $request->intro;
        $insertRecord->address = $request->address?? "";
        $insertRecord->city = $request->city ?? "";
        $insertRecord->country = $request->country ?? "";
        $insertRecord->phone = $request->phone ?? "";
        $insertRecord->mobile = $request->mobile ?? "";
        $insertRecord->fax = $request->fax ?? "";
        $insertRecord->emailAt = $request->emailAt ?? "";
        $insertRecord->emailInfo = $request->emailInfo ?? "";
        $insertRecord->save();
        return redirect()->route('contact.contact')->with('success','Contact successfully Saved');
    }
}
