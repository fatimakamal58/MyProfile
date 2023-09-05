<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Auth;
use Hash;
use Sesstion;
use Mail;
use App\Mail\ForgotPasswordMail;

class AuthController extends Controller
{
    public function login(Request $request){
    //    $password="123456789";
    //    $dd=Hash::make($password);
    //    dd($dd);
    return view('backend.auth.login');
    }

    public function forgot(Request $request)
     {
         return view('backend.auth.forgot');
     }

    public function login_admin(Request $request){
        if(Auth::attempt(['email' => $request->email, 'password' => $request->password], true)){
            if(!empty(Auth::User()->status) ){
                if(Auth::User()->is_role =='1'){
                    return redirect()->route('admin.dashboard');
                }else{
                    return redirect()->route('Auth.login')->with('error','You are not Admin !!');
                }     
            }
            else{
                $userId = Auth::User()->id;
                Auth::logout();
                $user = User::find($userId);
                return redirect()->route('Auth.login')->with('success','This Email is not verified yet !!');
            }
        }else{
            return redirect()->back()->with('error','Please enter the correct Email and Password !!');
        }
    }
    public function logout()
    {
        Auth::logout();
        return redirect()->route('Auth.login');
    }
    public function forgot_admin(Request $request)
    {
        //$rendomePassword = rand(111111111,999999999);
        $rendomePassword ="123456789";
        $user = User::where('email','=',$request->email)->first();
        if(!empty($user)){
            $user->password = Hash::make($rendomePassword);
            $user->save();

            $user->passwordRendome = $rendomePassword;
            //Mail::to($user->email)->send(new ForgotPasswordMail($user));
            return redirect()->back()->with('success','Password Successfull send to Your email box . Please check your email box !!');
        }else
        {
            return redirect()->back()->with('error','Email ID Not Found !!');
        }
    }


}


