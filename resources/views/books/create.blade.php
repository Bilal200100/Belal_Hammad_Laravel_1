@extends('layouts.app')

@section('content')
    <h2>Add Book</h2>

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <input type="text" name="title" class="form-control" placeholder="Title">
        </div>

        <div class="mb-3">
            <input type="text" name="author" class="form-control" placeholder="Author">
        </div>

        <div class="mb-3">
            <input type="number" name="year_published" class="form-control" placeholder="Year">
        </div>

        <button class="btn btn-success">Save</button>
    </form>
@endsection
