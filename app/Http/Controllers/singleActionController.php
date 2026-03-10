<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class singleActionController extends Controller
{
    public function __invoke(){
        return "<h1>Hello From Single Action Controller</h1>";
        
    }
}

// It has only 1 task to do which is automatically called
