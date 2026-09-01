<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\ContactMail;
use Exception;

class PublicController extends Controller
{
    public $users = [
        [
            'name' => 'Marilisa',
            'surname' => 'Difonzo',
            'role' => 'Responsabile vendite'
        ],
        [
            'name' => 'Mari',
            'surname' => 'Difonzo',
            'role' => 'Artigiana'
        ],
        [
            'name' => 'Mary',
            'surname' => 'Difonzo',
            'role' => 'Fotografa'
        ]
    ];


    public function homepage()
    {
        return view('welcome');
    }


    public function aboutMe()
    {
        return view('about-me', [
            'users' => $this->users
        ]);
    }


    public function aboutMeDetails($name)
    {
        foreach ($this->users as $user) {

            if ($name == $user['name']) {

                return view('about-me-details', [
                    'user' => $user
                ]);
            }
        }

        abort(404);
    }


    public function contacts()
    {
        return view('contacts');
    }


    public function contactMe(Request $request)
    {
        $request->validate([
            'user' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required|string|max:2000',
        ]);


        $userData = [
            'user' => $request->user,
            'email' => $request->email,
            'message' => $request->message,
        ];


        try {

            Mail::to(env('MAIL_TO_ADDRESS'))
                ->send(new ContactMail($userData));

        } catch (Exception $e) {

            return redirect()
                ->route('contacts')
                ->with(
                    'emailError',
                    'C\'è stato un problema con l\'invio della mail. Per favore riprova più tardi.'
                );
        }


        return redirect()
            ->route('contacts')
            ->with(
                'emailSent',
                'Hai correttamente inviato la tua mail!'
            );
    }


    public function profile()
    {
        return view('profile');
    }
}


