<?php

namespace App\Http\Controllers;

use App\Mail\contactMail;
use Illuminate\Http\Request;

use Illuminate\Routing\Controller;

use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\PublicController;


 class PublicController extends Controller
{

        public $articles = [
    ['name' => 'JBL cassa', 'cost' => '30eur', 'genre' => 'musica', 'img' => '/cassa.jpg'],
     ['name' => 'Borraccia Termica', 'cost' => '14eur', 'genre' => 'sport', 'img' => '/borraccia.jpg']
];
public function articles(){
return view('articoli', ['articles' => $this->articles]);
    }

public function welcome(){
    return view('welcome');
}

    public function articlesDetail($name){
        foreach ($this->articles as $article){
            if ($name == $article['name']){
                return view ('articlesDetail', ['article' => $article]);
            }
        }
    }

    public function contactUs(Request $request){

        $user = $request->input('user'); 
        $email = $request->input('email'); 
        $message = $request->input('message'); 
        $userData = compact('user', 'email', 'message');
        
        try{
            Mail::to($email)->send(new ContactMail($userData));
        }catch(Exception $e){
            return redirect(route('homepage'))->with('emailError', 'errore durante invio della mail, riprovare');
        }

    return redirect(route('home'))->with('emailSent', 'Hai inviato una email correttamente');

    }
}
