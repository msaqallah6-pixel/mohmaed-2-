<h1>Edit Book</h1>

<form method="POST" action="/books/{{ $book->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $book->title }}"><br><br>
    <input type="text" name="author" value="{{ $book->author }}"><br><br>
    <input type="number" name="year_published" value="{{ $book->year_published }}"><br><br>

    <button type="submit">Update</button>
</form>