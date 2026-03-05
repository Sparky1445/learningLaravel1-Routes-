<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::get('/post', function () {
//     return view('post');
// });

// The above route can also be written as:

Route::view('/post', 'post');

Route::get('/post/{id?}/{comment?}', function (string $id = null, string $comment = '1'){  //The qn mark makes the id optional
    if($id){
        return "<h1> Post ID: ".$id."\nComment:".$comment."</h1>";        
    }
})->whereIn('id', [1,2,3,4,5])->where('comment', '[0-9a-zA-Z]+')->name('postMethod');
// whereNumber('id', 1, 5);
//whereIn('id',);['movie', 'tv', 'music']);
// whereAlpha('id');
//whereAlphaNumeric('id');
// whereDate('id');
//where('id', '[@0-9]+');


//Named Routes --> No matter what we change the link address ie /post/1 or /papaaoa/23 or whatever
// The page will be called by its name which we gave above 


Route::view('/about', 'about');

Route::redirect('/about-us', '/about');