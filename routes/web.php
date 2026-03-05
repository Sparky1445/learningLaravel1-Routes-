<?php
//Now if someone tries to access URL that hasnt been defined then we use Fallback to handle it
Route::fallback(function(){
    return "<h1> This page is not available. Sorry!</h1>"
});

?>