<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPackage;
use App\Exports\SubscriptionPackagesExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;

class SubscriptionPackageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $model = SubscriptionPackage::query();

            return DataTables::eloquent($model)
            ->addIndexColumn()
            ->editColumn('price', function($data) {
                return 'Rp ' . number_format($data->price, 0, ',', '.');
            })
            ->editColumn('color', function($data) {
                return '<div class="d-flex align-items-center gap-2">
                            <span style="display:inline-block; width: 22px; height: 22px; background-color: ' . $data->color . '; border-radius: 4px; border: 1px solid #ccc;"></span>
                            <code>' . $data->color . '</code>
                        </div>';
            })
            ->addColumn('action', function($data) {
                $editUrl   = route('admin.paket-langganan.edit', $data->id);
                $deleteUrl = route('admin.paket-langganan.destroy', $data->id);
                $booksUrl  = route('admin.subscription-package-books.index', $data->id);
                $csrf   = csrf_field();
                $method = method_field('DELETE');

                $btnEdit = '<a href="' . $editUrl . '" class="btn btn-sm btn-outline-warning" title="Edit Paket">
                                <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                            </a>';

                $btnBooks = '<a href="' . $booksUrl . '" class="btn btn-sm btn-outline-info" title="Kelola Buku">
                                <i class="fa-solid fa-book me-1"></i> Buku
                            </a>';

                $btnDelete = '<form action="' . $deleteUrl . '" method="POST" class="d-inline" onsubmit="return confirm(\'Apakah Anda yakin ingin menghapus paket ini?\')">
                                ' . $csrf . '
                                ' . $method . '
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Paket">
                                    <i class="fa-solid fa-trash me-1"></i> Hapus
                                </button>
                              </form>';

                return '<div class="d-flex justify-content-center gap-2">' . $btnEdit . $btnBooks . $btnDelete . '</div>';          })
            ->rawColumns(['color', 'action'])
            ->make(true);
        }

        return view('subscription-packages.index');
    }

    /**
     * Ekspor data paket langganan ke Excel
     */
    public function exportExcel()
    {
        return Excel::download(new SubscriptionPackagesExport, 'data-paket-langganan.xlsx');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('subscription-packages.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'color'       => ['required', 'string', 'max:50'],
            'price'       => ['required', 'numeric', 'min:0'],
        ]);

        SubscriptionPackage::create($validated);

        return redirect()->route('admin.paket-langganan.index')
            ->with('success', 'Paket langganan berhasil ditambahkan.');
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
        $subscriptionPackage = SubscriptionPackage::findOrFail($id);
        return view('subscription-packages.edit', compact('subscriptionPackage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $subscriptionPackage = SubscriptionPackage::findOrFail($id);

        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:255'],
            'color'       => ['required', 'string', 'max:50'],
            'price'       => ['required', 'numeric', 'min:0'],
        ]);

        $subscriptionPackage->update($validated);

        return redirect()->route('admin.paket-langganan.index')
            ->with('success', 'Paket langganan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $subscriptionPackage = SubscriptionPackage::findOrFail($id);
        $subscriptionPackage->delete();

        return redirect()->route('admin.paket-langganan.index')
            ->with('success', 'Paket langganan berhasil dihapus.');
    }
}
