<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.books.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $BookCategories = BookCategory::all();
        return view('admin.books.create', compact('BookCategories'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'cover' => [
                'required',
                'image',
                'mimes:jpeg,png,jpg,gif,svg',
                'max:2048'
            ],
            'title' =>
            [
                'required',
            ],
            'writer' =>
            [
                'required',
            ],
            'publisher' =>
            [
                'required',
            ],
            'price' =>
            [
                'required',
                'numeric',
            ],
            'description' =>
            [
                'nullable',
            ],
            'language' =>
            [
                'required',
            ],
            'book_category_id' =>
            [
                'required',
                'exists:book_categories,id',
            ],
            'release_date' =>
            [
                'required',
                'date',
            ],
            'page_of_book' =>
            [
                'required',
                'numeric',
            ],
        ]);

        // kalau input file cover ada file nya aka proses simpen file ke storage
        if ($request->file('cover')){
            $cover = $request->file('cover');
            // bikin nama file dari waktu gambar di upload disambungkan "." ekstensi file : 1234.jp (contoh hasil nama file)
            $nameFile = time() . '.' . $cover->getClientOriginalExtension();
            // disk : menyimpan strorage (nanti diganti ke layanan cloud setealah di hosting)
            // putFiles : ('nama_folder', file_yang_disimpan, 'nama_file')
            Storage::disk('public')->putFileAs('book_covers', $cover, $nameFile);
            // ambil alamat gambar untuk disimpan di database, timpa data cover yang sudah divalidasi
            $validatedData['cover'] = Storage::url('book_covers/' . $nameFile);

        };

        //simpan data ke model book, data yang disimpan data data dari hasil validasi
        Book::create($validatedData);
        return redirect()->route('admin.books.index')->with('success', 'Buku berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
