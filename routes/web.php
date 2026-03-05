
// Grouped Routes
Route::prefix('page')->group(function(){
    Route::get('/', function(){
        return view('page.index');
    })

    Route::get('/about', function(){
        return view('page.about');
    });

    Route::get('/contact', function(){
        return view('page.contact');
    });
})

