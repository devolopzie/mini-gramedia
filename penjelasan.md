# Penjelasan Tugas 6 — Mini Gramedia

---

## File yang Diubah & Ditambahkan

---

### 1. `app/Http/Controllers/HomeController.php` ✏️ DIUBAH

**Sebelumnya** — method `index()` saja, tidak ada method lain:
```php
class HomeController extends Controller
{
    public function index(){
        $subscriptionPackages = SubscriptionPackage::latest()->take(3)->get();
        $latestBooks = Book::orderBy('created_at', 'desc')->take(3)->get();
        $freeBooks = Book::where('price', 0)->orderBy('created_at', 'desc')->take(3)->get();

        return view('home', compact('subscriptionPackages', 'latestBooks', 'freeBooks'));
    }
}
```

**Sesudahnya** — ditambah method `categoryBooks()` baru:
```php
// METHOD BARU untuk Tugas 6b
public function categoryBooks(Request $request, $id){
    $category = BookCategory::findOrFail($id);

    $query = Book::where('book_category_id', $id);

    if ($request->has('search') && $request->search != '') {
        $search = $request->search;
        $query->where(function($q) use ($search) {
            $q->where('title', 'like', '%' . $search . '%')
              ->orWhere('writer', 'like', '%' . $search . '%');
        });
    }

    $sort = $request->get('sort', 'terbaru');
    if ($sort == 'termurah') {
        $query->orderBy('price', 'asc');
    } elseif ($sort == 'termahal') {
        $query->orderBy('price', 'desc');
    } else {
        $query->orderBy('created_at', 'desc');
    }

    $books = $query->get();

    return view('category-books', compact('category', 'books', 'sort'));
}
```

#### Penjelasan tiap code baru di `categoryBooks()`:

| Code | Fungsinya |
|------|-----------|
| `Request $request` | Parameter untuk menerima data dari URL seperti `?search=...&sort=...`. Otomatis diisi Laravel dari request yang masuk |
| `$id` | ID kategori yang diklik user, diambil dari URL `/kategori/{id}` |
| `BookCategory::findOrFail($id)` | Cari kategori berdasarkan ID. Kalau tidak ketemu, otomatis tampil halaman **404**. Lebih aman dari `find()` biasa yang diam-diam return null |
| `Book::where('book_category_id', $id)` | Filter buku yang hanya punya kategori sesuai ID yang dipilih. Belum di-`get()` dulu supaya bisa ditambah filter lain setelahnya |
| `$request->has('search')` | Mengecek apakah user mengisi kotak search atau tidak. Kalau kosong, skip filter search |
| `'like', '%' . $search . '%'` | Pencarian tidak harus persis sama. `%` artinya "apapun sebelum/sesudah kata ini". Misal cari "Harry" bisa ketemu "Harry Potter", "Harry Styles" |
| `$query->where(function($q) use ($search) {...})` | Grouping kondisi WHERE agar `orWhere` tidak bocor ke luar dan tidak menimpa filter kategori. `use ($search)` = membawa variabel `$search` dari luar masuk ke dalam fungsi anonim |
| `$request->get('sort', 'terbaru')` | Ambil nilai `sort` dari URL (`?sort=termurah`). Kalau tidak ada nilainya, defaultnya pakai `'terbaru'` |
| `orderBy('price', 'asc')` | Urutkan dari harga terkecil ke terbesar. `asc` = ascending = naik |
| `orderBy('price', 'desc')` | Urutkan dari harga terbesar ke terkecil. `desc` = descending = turun |
| `compact('category', 'books', 'sort')` | Kirim 3 variabel sekaligus ke view. Sama seperti nulis `['category' => $category, 'books' => $books, 'sort' => $sort]` tapi lebih ringkas |

> **Kenapa `$query->get()` dipanggil paling akhir?**
> Karena Laravel pakai sistem "Query Builder" — selama belum dipanggil `->get()`, query belum dieksekusi ke database.
> Jadi kita bisa tambah `.where()`, `.orderBy()` dulu sepuasnya, baru terakhir panggil `->get()` untuk ambil datanya.
> Ini namanya **Lazy Evaluation** / **Deferred Execution**.

---

### 2. `resources/views/components/navbar.blade.php` ✏️ DIUBAH

**Sebelumnya** — link kategori tidak kemana-mana:
```html
<a href="#" class="text-reset d-block">{{ $navCat->name }}</a>
```

**Sesudahnya** — link mengarah ke halaman kategori buku:
```html
<a href="{{ route('category.books', $navCat->id) }}" class="text-reset d-block">{{ $navCat->name }}</a>
```

#### Penjelasan:

| Code | Fungsinya |
|------|-----------|
| `route('category.books', $navCat->id)` | Generate URL otomatis ke halaman kategori buku. Hasilnya jadi `/kategori/1`, `/kategori/2`, dst. Lebih aman dari nulis URL manual karena kalau route-nya diganti, link ini ikut update otomatis |
| `$navCat->id` | ID dari tiap kategori yang lagi di-loop di foreach, dikirim sebagai parameter ke URL |

**Kenapa diubah?**
Sebelumnya link kategori di navbar cuma `href="#"` yang tidak kemana-mana. Sekarang tiap kategori yang diklik akan membuka halaman daftar buku sesuai kategorinya.

---

### 3. `resources/views/category-books.blade.php` ✨ FILE BARU

File ini adalah **halaman baru** yang muncul ketika user mengklik salah satu kategori. Berikut penjelasan tiap bagian:

#### a) Breadcrumb (navigasi posisi halaman)
```html
<a href="{{ route('home') }}">Home</a> / {{ $category->name }}
```
Fungsi: Memberitahu user sekarang ada di mana. Mirip seperti tulisan "Home > Novel" yang sering ada di toko online.

---

#### b) Form Search & Sort
```html
<form method="GET" action="{{ route('category.books', $category->id) }}">
    <input type="text" name="search" value="{{ request('search') }}" />
    <select name="sort" onchange="this.form.submit()">
        <option value="terbaru" {{ $sort == 'terbaru' ? 'selected' : '' }}>Buku Terbaru</option>
        <option value="termurah" {{ $sort == 'termurah' ? 'selected' : '' }}>Harga Termurah</option>
        <option value="termahal" {{ $sort == 'termahal' ? 'selected' : '' }}>Harga Termahal</option>
    </select>
</form>
```

| Code | Fungsinya |
|------|-----------|
| `method="GET"` | Data form dikirim lewat URL (`?search=harry&sort=termurah`), bukan disembunyikan. Ini standar untuk halaman pencarian supaya hasil search bisa di-bookmark atau di-share |
| `name="search"` | Nama parameter yang dikirim ke controller. Harus sama dengan yang dicek di `$request->has('search')` |
| `name="sort"` | Nama parameter untuk urutan. Dikirim ke controller dan dicek di `$request->get('sort', 'terbaru')` |
| `onchange="this.form.submit()"` | Ketika user pilih opsi sort, form langsung auto-submit tanpa perlu klik tombol Cari. `this` = elemen `<select>` itu sendiri, `.form` = form induknya, `.submit()` = kirim form secara otomatis |
| `value="{{ request('search') }}"` | Mempertahankan teks yang sudah diketik user setelah halaman reload. Kalau tidak ada ini, kotak search akan kosong lagi setiap halaman dibuka |
| `{{ $sort == 'termurah' ? 'selected' : '' }}` | **Operator ternary** (singkatan dari if-else). Artinya: kalau `$sort` sama dengan `'termurah'` maka tulis kata `selected`, kalau tidak, tulis kosong. Fungsinya agar dropdown menampilkan pilihan yang sedang aktif/dipilih |

---

#### c) Info hasil pencarian
```php
Menampilkan <strong>{{ $books->count() }}</strong> buku
```
`$books->count()` = menghitung total jumlah buku yang ditemukan dari hasil query.

---

#### d) Daftar Buku dengan `@forelse`
```php
@forelse ($books as $book)
    {{-- tampilkan buku --}}
@empty
    <p>Belum ada buku dalam kategori ini.</p>
@endforelse
```
`@forelse` = seperti `@foreach` biasa, tapi punya blok `@empty` yang tampil kalau koleksi datanya kosong. Lebih praktis dari harus nulis `@if(count($books) > 0) @foreach...`.

---

## Alur Kerja Secara Keseluruhan (Flow)

```
User klik nama kategori di navbar
        |
        v
URL berubah → /kategori/3
        |
        v
routes/web.php mencocokkan route:
Route::get('/kategori/{id}', [HomeController::class, 'categoryBooks'])->name('category.books');
        |
        v
HomeController@categoryBooks($request, $id = 3) dipanggil
  ├── Cari kategori ID 3 di tabel book_categories → simpan ke $category
  ├── Buat query buku dengan book_category_id = 3
  ├── Kalau ada ?search= → tambah filter LIKE ke query
  ├── Kalau ada ?sort= → tambah orderBy ke query
  └── Eksekusi query → simpan ke $books
        |
        v
return view('category-books', compact('category', 'books', 'sort'))
        |
        v
resources/views/category-books.blade.php ditampilkan ke user
  ├── Header: Nama kategori + breadcrumb
  ├── Form: Search bar + Dropdown sort
  ├── Info: "Menampilkan X buku dalam kategori Y"
  └── Grid: Daftar buku (cover, penulis, judul, harga)
```

---

## Kenapa Method Tidak Dibikin di Controller Baru?

Method `categoryBooks()` dimasukkan ke `HomeController` yang sudah ada, bukan ke controller baru. Alasannya:

- **`BookCategoryController`** sudah punya peran sendiri yaitu CRUD admin untuk kelola data kategori (tambah, edit, hapus)
- Halaman ini adalah halaman **publik untuk user biasa**, bukan untuk admin
- Lebih simpel dan konsisten dengan pattern yang sudah ada di project
- Route-nya pun sudah dipasang dari awal di `web.php` mengarah ke `HomeController`

---

## Ringkasan Perubahan

| File | Status | Yang Diubah/Ditambah |
|------|--------|----------------------|
| `HomeController.php` | ✏️ Diubah | Tambah method `categoryBooks()` + import `BookCategory` |
| `navbar.blade.php` | ✏️ Diubah | Link kategori dari `#` jadi `route('category.books', id)` |
| `category-books.blade.php` | ✨ Baru | Halaman baru: nama kategori, search, sort, daftar buku |
