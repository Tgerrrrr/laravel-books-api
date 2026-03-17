<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Http\Resources\BookResource;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    // GET /api/books
    public function index()
    {
        $books = Book::latest()->paginate(5);

        return new BookResource(true, 'List Data Books', $books);
    }

    // POST /api/books
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'required',
            'year' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::create([
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'year' => $request->year
        ]);

        return new BookResource(true, 'Data Book Berhasil Ditambahkan!', $book);
    }

    // GET /api/books/{id}
    public function show($id)
    {
        $book = Book::find($id);

        return new BookResource(true, 'Detail Data Book!', $book);
    }

    // PUT /api/books/{id}
    public function update(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'title' => 'required',
            'author' => 'required',
            'publisher' => 'required',
            'year' => 'required|numeric'
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        $book = Book::find($id);

        $book->update([
            'title' => $request->title,
            'author' => $request->author,
            'publisher' => $request->publisher,
            'year' => $request->year
        ]);

        return new BookResource(true, 'Data Book Berhasil Diubah!', $book);
    }

    // DELETE /api/books/{id}
    public function destroy($id)
    {
        $book = Book::find($id);

        $book->delete();

        return new BookResource(true, 'Data Book Berhasil Dihapus!', null);
    }
}