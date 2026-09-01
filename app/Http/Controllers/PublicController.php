<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use Exception;


class PublicController extends Controller
{
    public  $users = [
        ['name'=> 'Marilisa', 'surname'=> 'Difonzo', 'role'=>'Responsabile vendite'],
         ['name'=> 'Mari', 'surname'=> 'Difonzo', 'role'=>'Artigiana'],
         ['name'=> 'Mary', 'surname'=> 'Difonzo', 'role'=>'Fotografa']
    ];

    public function homepage ()
    {
       return view('welcome');
    }
    
    public function aboutMe(){
    return view('about-me', ['users' => $this->users]);
    }
    
    public function aboutMeDetails($name){
    foreach($this->users as $user){
        if($name == $user['name']){
            return view('about-me-details', ['user'=>$user]);
        }
    }
}

public function contact()
{
    return view('contacts');
}

public function contactMe(Request $request)
{
    $user = $request->input('user');
    $email = $request->input('email');
    $message= $request->input('message');
    $userData = compact('user', 'email', 'message');

    
    try{
        Mail::to($email)->send(new ContactMail($userData)); 
     } catch(Exception $e){
        return redirect()->route('homepage')->with('emailError', "C'è stato un problema con l'invio della mail. Per favore riprova più tardi!");
     }
     return redirect(route('homepage'))->with('emailSent', "Hai correttamente inviato una mail");
}

public function profile()
{
    return view('profile');
}
}





