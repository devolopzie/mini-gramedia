@extends('layout.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success my-3">
                {{ session('success') }}
            </div>
        @endif
        <div class="d-flex justify-content-between">
            <h3>Data Buku</h3>
            <div class="d-flex gap-2">
                <a href="{{ route('admin.books.export') }}" class="btn btn-outline-success">
                    <i class="fa-solid fa-file-excel me-1"></i> Ekspor Excel
                </a>
                <a href="{{ route('admin.books.create') }}" class="btn btn-success">Tambah Buku</a>
            </div>
        </div>
        <table class="table table-bordered mt-3" id="data-buku">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Sampul buku</th>
                    <th>Judul</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Jumlah Halaman</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>

    <div class="modal modal-blur fade" id="modal-detail" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Detail Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3 align-items-start">
                    <div class="col-12 col-md-4">
                        <img src="" id="data-cover" class="img-fluid w-100" />
                    </div>
                    <div class="col-12 col-md-8">
                        <h3 class="text-primary" id="data-title"></h3>
                        <p class="badge badge-primary" id="data-category"></p>
                        <div class="row">
                            <div class="col-12 col-sm-6">
                                <p>Harga <br> <span id="data-price" class="text-success"></span></p>
                                <p>Penerbit <br> <span id="data-publisher"></span></p>
                                <p>Tanggal Rilis <br> <span id="data-release-date"></span></p>
                            </div>
                            <div class="col-12 col-sm-6">
                            <p>Penulis <br> <span id="data-writer"></span></p>
                            <p>Bahasa <br> <span id="data-language"></span></p>
                            <p>Jumlah Halaman <br> <span id="data-page-of-book"></span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="border-top mt-3 pt-3">
                    <strong>Deskripsi Buku</strong>
                    <p id="data-description" class="mb-0" style="white-space: pre-line"></p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn me-auto" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/dompurify@3.2.6/dist/purify.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#data-buku').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.books.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'coverImg',
                        name: 'coverImg',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'title',
                        name: 'title'
                    },
                    {
                        data: 'book_category_id',
                        name: 'book_category_id',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'price',
                        name: 'price'
                    },
                    {
                        data: 'page_of_book',
                        name: 'page_of_book',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
            });

            //proses memunculkan modal ketika btn detail diklik
            $('#data-buku').on('click', '#btn-detail', function() {
                const btn = $(this);
                //ambil data atribut data title
                let title = btn.data('title');
                let category = btn.data('category');
                let price = btn.data('price');
                let publisher = btn.data('publisher');
                let writer = btn.data('writer');
                let language = btn.data('language');
                let page_of_book = btn.data('page_of_book');
                let release_date = btn.data('release_date');
                let description = btn.data('description');

                //simpan data yang dikosongkan
                $('#data-title').text(title);
                $('#data-category').text(category);
                $('#data-price').text(price);
                $('#data-publisher').text(publisher);
                $('#data-writer').text(writer);
                $('#data-language').text(language);
                $('#data-page-of-book').text(page_of_book);
                $('#data-release-date').text(release_date);
                $('#data-description').html(DOMPurify.sanitize(description));

                //isi src gambar di modal dengan data cover yg dikirim di datatable controller
                let cover = btn.data('cover');
                $('#data-cover').attr('src', cover);

                //pangill modal munculkan
                $('#modal-detail').modal('show');
            });
        });
    </script>
@endpush