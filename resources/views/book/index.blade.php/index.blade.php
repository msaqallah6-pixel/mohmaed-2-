@foreach($books as $book)
    <p>{{ $book->title }} - {{ $book->author }}</p>

    <a href="/books/{{ $book->id }}/edit">Edit</a>

    <form method="POST" action="/books/{{ $book->id }}">
        @csrf
        @method('DELETE')
        <button type="submit">Delete</button>
    </form>
@endforeach