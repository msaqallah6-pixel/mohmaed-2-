<?php

use App\Http\Controllers\BookController;

Route::resource('books', BookController::class);
use Illuminate\Http\Request;

Route::get('/login', function () {
    return view('login');
});

Route::post('/login', function (Request $r) {

    if ($r->username == 'admin' && $r->password == '1234') {
        session(['user' => 'admin']);
        return redirect('/books');
    }

    return "Wrong login";
});