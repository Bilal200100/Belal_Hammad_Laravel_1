@extends('layouts.app')

@section('content')
    <h2>Edit Book</h2>

    <form action="{{ route('books.update', $book->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <input type="text" name="title" class="form-control" value="{{ $book->title }}">
        </div>

        <div class="mb-3">
            <input type="text" name="author" class="form-control" value="{{ $book->author }}">
        </div>

        <div class="mb-3">
            <input type="number" name="year_published" class="form-control" value="{{ $book->year_published }}">
        </div>

        <button class="btn btn-primary">Update</button>
    </form>
@endsection
