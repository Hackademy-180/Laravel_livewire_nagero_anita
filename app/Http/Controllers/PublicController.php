<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PublicController extends Controller
{
    //

    public function homepage()
    {
        return view('welcome'); 
    }


    // nuova vista e pagina
    public function posts()
    {
        return view('posts');
    }
}
