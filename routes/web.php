<?php

use Illuminate\Support\Facades\Route;

function getUsers(){
    return [
        1 => ['name' => "Rahul", 'age' => 20, "city" => "Mumbai"],
        2 => ['name' => "Sagar", 'age' => 21, "city" => "Pune"],
        3 => ['name' => "Atharwa", 'age' => 22, "city" => "Delhi"],
    ];
}

Route::get('/', function () {
    return view('test');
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