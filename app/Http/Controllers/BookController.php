<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index() {
        return view('books.index', ['books' => Book::where('status',1)->get()]);
    }

    public function create() {
        return view('books.create');
    }

    public function store(Request $r) {
        Book::create($r->all());
        return redirect('/books');
    }

    public function destroy($id) {
        Book::find($id)->update(['status'=>0]);
        return redirect('/books');
    }
    public function edit($id) {
    return view('books.edit', ['book' => Book::find($id)]);
}

public function update(Request $r, $id) {
    Book::find($id)->update($r->all());
    return redirect('/books');
}
public function __construct() {
    if (!session()->has('user')) {
        redirect('/login')->send();
        sssssss
    }ssssssssssssssssssssssssssssss
}
}