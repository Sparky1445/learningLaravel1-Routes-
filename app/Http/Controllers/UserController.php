<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function showProfile($id){
        return view('profile', compact('id'));
    }

    public function showHome(){
        return view('home');
    }

}

// We dont need to pass values in array , we can also pass it using compact() function 
// if the name of the key and value is the same 
