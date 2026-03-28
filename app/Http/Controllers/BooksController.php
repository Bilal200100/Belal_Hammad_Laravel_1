<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BooksController extends Controller
{
    public function index()
    {
        $books = Book::where('status', 1)->get();

        return view('books.index', compact('books'));
    }

    public function create() {
        return view('books.create');
    }

    public function edit($id)
    {
        $book = Book::findOrFail($id);

        return view('books.edit', compact('book'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year_published' => 'required|integer',
        ]);

        Book::create($validated);
        return redirect()->back()->with('success', 'Book added successfully!');
    }
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'year_published' => 'required|integer'
        ]);
        $book->update($validated);
        return redirect()->back()->with('success', 'Book updated successfully!');
    }
    public function destroy($id)
    {
        $book = Book::findOrFail($id);
        $book->update(['status' => 0]);
        return redirect()->back()->with('success', 'Book deleted successfully!');
    }

}
