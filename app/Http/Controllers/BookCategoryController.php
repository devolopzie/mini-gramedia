<?php

namespace App\Http\Controllers;

use App\Models\BookCategory;
use App\Exports\BookCategoriesExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Yajra\DataTables\Facades\DataTables;

class BookCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $model = BookCategory::withCount('books');
            
            return DataTables::eloquent($model)
            ->addIndexColumn()
            ->editColumn('created_at', function($data) {
                return $data->created_at ? $data->created_at->format('d M Y, H:i') : '-';
            })
            ->addColumn('books_count', function($data) {
                return '<span class="badge bg-blue-lt">'.($data->books_count ?? 0).' Buku</span>';
            })
            ->addColumn('action', function($data) {
                // Pastikan menggunakan nama route yang benar sesuai di web.php
                $editUrl = route('admin.kategori-buku.edit', $data->id);
                $deleteUrl = route('admin.kategori-buku.destroy', $data->id);
                $csrf = csrf_field();
                $method = method_field('DELETE');

                $btnEdit = '<a href="'. $editUrl . '" class="btn btn-sm btn-outline-warning" title="Edit Kategori">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                            </a>';

                $btnDelete = '<form action="'. $deleteUrl .'" method="POST" class="d-inline" onsubmit="return confirm(\'Apakah kamu yakin ingin menghapus kategori ini?\')">
                                ' . $csrf . '
                                ' . $method . '
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Kategori">
                                    <i class="fa-solid fa-trash me-1"></i> Hapus
                                </button>
                              </form>';

                return '<div class="d-flex justify-content-center gap-2">' . $btnEdit . $btnDelete . '</div>';
            })
            ->rawColumns(['action', 'books_count'])
            ->make(true);
        }

        $categories = BookCategory::withCount('books')->get();
        return view('book-categorys.index', compact('categories'));
    }

    /**
     * Ekspor data kategori buku ke Excel
     */
    public function exportExcel()
    {
        return Excel::download(new BookCategoriesExport, 'data-kategori-buku.xlsx');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('book-categorys.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validateData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        BookCategory::create($validateData);
        return redirect()->route('admin.kategori-buku.index')->with('success', 'Kategori buku berhasil ditambahkan.');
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
        $bookCategory = BookCategory::findOrFail($id);
        $category = $bookCategory;
        return view('book-categorys.edit', compact('bookCategory', 'category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $bookCategory = BookCategory::findOrFail($id);

        $validateData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $bookCategory->update($validateData);
        return redirect()->route('admin.kategori-buku.index')->with('success', 'Kategori buku telah berhasil diubah.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $bookCategory = BookCategory::findOrFail($id);
        $bookCategory->delete();

        return redirect()->route('admin.kategori-buku.index')->with('success', 'Kategori buku telah berhasil dihapus.');
    }
}
