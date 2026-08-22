<?php

namespace App\Http\Controllers;

use App\Models\Book;
use DB;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        {
            $books = DB::table('books')
                ->join('book_categories', 'book_categories.id', '=', 'books.book_catagory')
                ->join('book_sub_categories', 'book_sub_categories.id', '=', 'books.book_sub_catagory')
                ->join('book_child_categories', 'book_child_categories.id', '=', 'books.book_child_catagory')
                ->join('authors', 'authors.id', '=', 'books.author_id')
                ->select('books.*', 'book_categories.title', 'book_sub_categories.sub_title', 'book_child_categories.child_title', 'authors.fullname')->where('is_deleted', 0)->get();
            return view('backend.books', compact('books'));
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_title' => ['required', 'string', 'max:255'],
            'thumbnail' => ['required', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'book_category' => ['required', 'integer', 'exists:book_categories,id'],
            'book_sub_category' => ['required', 'integer', 'exists:book_sub_categories,id'],
            'book_child_category' => ['required', 'integer', 'exists:book_child_categories,id'],
            'description' => ['required', 'string'],
            'author_id' => ['required', 'integer', 'exists:authors,id'],
            'published_year' => ['required', 'date'],
            'featured_or_not' => ['nullable'],
            'anyflip_books_link' => ['nullable', 'url', 'max:2048'],
        ]);

        $book = new Book();
        $book->book_title = $validated['book_title'];
        $book->book_catagory = $validated['book_category'];
        $book->book_sub_catagory = $validated['book_sub_category'];
        $book->book_child_catagory = $validated['book_child_category'];
        $book->description = $validated['description'];
        $book->anyflip_books_link = $validated['anyflip_books_link'] ?? null;
        $book->author_id = $validated['author_id'];
        $book->published_year = $validated['published_year'];
        $book->status = $validated['featured_or_not'] ?? 0;
        $book->is_deleted = 0;

        $thumbnail = $request->file('thumbnail');
        $img_name = bin2hex(random_bytes(16)) . '.' . $thumbnail->extension();
        $thumbnail->move(public_path('uploads/books/thumbnails/'), $img_name);
        $book->thumbnail = '/uploads/books/thumbnails/' . $img_name;

        $book->save();

        return redirect()->back()->with('message', 'Book created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Book $book,$id)
    {
        $books = DB::table('books')
            ->join('book_categories', 'book_categories.id', '=', 'books.book_catagory')
            ->join('book_sub_categories', 'book_sub_categories.id', '=', 'books.book_sub_catagory')
            ->join('book_child_categories', 'book_child_categories.id', '=', 'books.book_child_catagory')
            ->join('authors', 'authors.id', '=', 'books.author_id')
            ->select('books.*', 'book_categories.title', 'book_sub_categories.sub_title', 'book_child_categories.child_title', 'authors.fullname')
            ->where('is_deleted', 0)
            ->get();
        $editBooks = DB::table('books')
            ->join('book_categories', 'book_categories.id', '=', 'books.book_catagory')
            ->join('book_sub_categories', 'book_sub_categories.id', '=', 'books.book_sub_catagory')
            ->join('book_child_categories', 'book_child_categories.id', '=', 'books.book_child_catagory')
            ->join('authors', 'authors.id', '=', 'books.author_id')
            ->select('books.*', 'book_categories.title', 'book_sub_categories.sub_title', 'book_child_categories.child_title', 'authors.fullname')
            ->where('is_deleted', 0)
            ->where('books.id', $id)
            ->first();
           
        return view('backend.books', compact('books', 'editBooks'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    
   

    $validated = $request->validate([
        'book_title' => ['required', 'string', 'max:255'],
        'book_category' => ['required', 'integer', 'exists:book_categories,id'],
        'book_sub_category' => ['required', 'integer', 'exists:book_sub_categories,id'],
        'book_child_category' => ['required', 'integer', 'exists:book_child_categories,id'],
        'description' => ['required', 'string'],
        'author_id' => ['required', 'integer', 'exists:authors,id'],
        'published_year' => ['required', 'date'],
        'featured_or_not' => ['nullable'],
        'anyflip_books_link' => ['nullable', 'url', 'max:2048'],
        'thumbnail' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
    ]);

    $book = Book::find($id);
    if (!$book) {
        return redirect()->back()->with('message', 'Book not found');
    }

    $book->book_title = $validated['book_title'];
    $book->book_catagory = $validated['book_category'];
    $book->book_sub_catagory = $validated['book_sub_category'];
    $book->book_child_catagory = $validated['book_child_category'];
    $book->description = $validated['description'];
    $book->anyflip_books_link = $validated['anyflip_books_link'] ?? null;
    $book->author_id = $validated['author_id'];
    $book->published_year = $validated['published_year'];
    $book->status = $validated['featured_or_not'] ?? 0;

    if ($request->hasFile('thumbnail')) {
        $thumbnail = $request->file('thumbnail');
        $img_name = bin2hex(random_bytes(16)) . '.' . $thumbnail->extension();
        $thumbnail->move(public_path('uploads/books/thumbnails/'), $img_name);
        $save_url = '/uploads/books/thumbnails/' . $img_name;
        $book->thumbnail = $save_url;
    }

    $book->save();

    return redirect('/addbooks')->with('message', 'Book updated successfully');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book, $id)
    {
        {

            DB::table('books')->where('id', $id)->update(
                [
                    'is_deleted' => 1,
                ]
            );

            return redirect()->back()->with('message', 'Book has been deleted successfully');
        }
    }
}