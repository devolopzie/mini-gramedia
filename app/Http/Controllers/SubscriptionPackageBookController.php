<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SubscriptionPackage;
use App\Models\SubscriptionPackageBook;
use App\Models\Book;
use Yajra\DataTables\Facades\DataTables;

class SubscriptionPackageBookController extends Controller
{
    public function index($subscriptionPackageId, Request $request)
    {
        return $this->show($subscriptionPackageId, $request);
    }

    public function show($subscriptionPackageId, Request $request)
    {
        $subscriptionPackage = SubscriptionPackage::findOrFail($subscriptionPackageId);
        // semua data buku untuk dipilih mana yang akan di tautkan ke paket langganan

        if (request()->ajax()) {
            $model = Book::query()->with('bookCategory');
            return DataTables::eloquent($model)
                ->addIndexColumn()
                ->addColumn('coverImg', function ($row) {
                    //asset: mengambil file yang ada di folder public
                    return '<img src="' . asset($row->cover) . '" width="100" class="d-block mx-auto" />';
                })
                ->editColumn('price', function ($row) {
                    return 'Rp. ' . number_format($row->price, 0, ',', '.');
                })
                ->editColumn('title', fn($row) => e($row->title))
                ->editColumn('writer', fn($row) => e($row->writer))
                ->editColumn('book_category_id', function ($row) {
                    //bookCategory diambil dari func relasi bookCategory yg ada di model Book
                    return e($row->bookCategory?->name ?? '-');
                })
                ->rawColumns(['coverImg'])
                ->toJson();
        }

        return view('subscription-packages.books', compact('subscriptionPackage'));
    }

    public function store(Request $request, $id) {
        $request->validate([
            'book_id' => ['required', 'array'],
            'book_id.*' => ['exists:books,id'],
        ], [
            'book_id.required' => 'Pilih minimal satu buku untuk ditambahkan ke paket langganan.',
        ]);

        $bookIds = $request->book_id;
        foreach($bookIds as $bookId){
            SubscriptionPackageBook::firstOrCreate([
                'subscription_package_id' => $id,
                'book_id' => $bookId,
            ]);
        }
        return redirect()->back()->with('success', 'Buku berhasil ditambahkan ke paket langganan');
    }

    public function destroy($packageId, $id)
    {
        $item = SubscriptionPackageBook::where('subscription_package_id', $packageId)
            ->where('id', $id)
            ->firstOrFail();

        $item->delete();

        return redirect()->back()->with('success', 'Buku berhasil dihapus dari paket langganan');
    }
}
