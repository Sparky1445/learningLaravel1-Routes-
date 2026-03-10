<?php

use App\Http\Controllers\UserController;
use App\Http\Controllers\singleActionController;
use Illuminate\Support\Facades\Route;

function getUsers(){
    return [
        1 => ['name' => "Rahul", 'age' => 20, "city" => "Mumbai"],
        2 => ['name' => "Sagar", 'age' => 21, "city" => "Pune"],
        3 => ['name' => "Atharwa", 'age' => 22, "city" => "Delhi"],
    ];
}

Route::get("/profile/{id}", [UserController::class, 'showProfile'])->name('profile');
Route::get("/home", [UserController::class, 'showHome'])->name('home');

//Above two rotes can be clubbed together as they are part of the same controller

// Route::controller(UserController::class)->group(function(){
    // Route::get("/profile/{id}", 'showProfile')->name('profile');
    // Route::get("/home", 'showHome')->name('home');
// });

Route::get("/single", singleActionController::class); //Only has one task to do

Route::fallback(function(){
    return "404 Not Found";
});

Route::get('/', function () {
    return response("Hello World!",200);
});



Route::get("/users",function (){
    $username = "Atharwa";
    $age = 21;
    $names = getUsers();

    return view("users",[
        "username" => $username,
        "code"=> '<script> alert("Hello World") </script>',
        "age"=> $age,
        "names"=> $names
    ]);
});

Route::get("/users/{id}", function($id){
    $users = getUsers();
    abort_if(!isset($users[$id]),404);
    $user = $users[$id];


    
    return view("user",[
        "id"=> $id,
        "user"=> $user
    ]);
})->name('view.user');

// Method 2

// Route::get("/users",function(){
    // $username = "Atharwa";
    // $age = 21;
    // return view("users")->with("username",$username)->with("age",$age);
// });


//Method 3

//Route::get("/users",function(){
    // $username = "Atharwa";
    // $city = "Pune";
    // return view("users")->withUser($username)->withCity($city);
// })

?>