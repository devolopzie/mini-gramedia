@extends('layout.app')

@section('content')
    <div class="container mt-3">
        @if (session('success'))
            <div class="alert alert-success my-3">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger my-3">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger my-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h3>Data Buku yang akan Dipilih untuk paket langganan <b>{{ $subscriptionPackage->name }}</b></h3>
        </div>

        <form action="{{ route('admin.subscription-package-books.store', $subscriptionPackage->id) }}" id="book-form" method="POST">
            @csrf
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <span class="fw-bold">Daftar Buku</span>
                    <button type="submit" class="btn btn-primary" id="submit-button" disabled>
                        Tambahkan Ke Paket Langganan (<span id="selected-count">0</span>)
                    </button>
                </div>
                <div class="card-body">
                    <table class="table table-bordered table-striped" id="data-buku">
                        <thead>
                            <tr>
                                <!-- untuk checkbox -->
                                <th class="text-center" style="width: 40px;">
                                    <input type="checkbox" id="select-all" class="form-check-input">
                                </th>
                                <th class="text-center" style="width: 50px;">#</th>
                                <th>Sampul Buku</th>
                                <th>Judul</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            var table = $("#data-buku").DataTable({
                processing: true,
                serverSide: true,
                order: [], // Agar kolom checkbox tidak otomatis memiliki indikator sorting
                ajax: "{{ route('admin.subscription-package-books.index', $subscriptionPackage->id) }}",
                columns: [
                    {
                        data: 'id',
                        name: 'id',
                        orderable: false,
                        searchable: false,
                        className: 'text-center align-middle',
                        render: function(data) {
                            return `<input type="checkbox" value="${data}" name="book_id[]" class="form-check-input book-checkbox">`;
                        }
                    },
                    {
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false,
                        className: 'text-center align-middle'
                    },
                    {
                        data: 'coverImg',
                        name: 'coverImg',
                        orderable: false,
                        searchable: false,
                        className: 'text-center align-middle'
                    },
                    {
                        data: 'title',
                        name: 'title',
                        className: 'align-middle'
                    },
                    {
                        data: 'book_category_id',
                        name: 'bookCategory.name',
                        className: 'align-middle'
                    },
                    {
                        data: 'price',
                        name: 'price',
                        className: 'align-middle'
                    },
                ]
            });

            // Fungsi untuk update status tombol dan counter
            function updateSelection() {
                let total = $('.book-checkbox').length;
                let checked = $('.book-checkbox:checked').length;

                $('#selected-count').text(checked);
                $('#submit-button').prop('disabled', checked === 0);

                // Sinkronkan checkbox header (select-all)
                $('#select-all').prop('checked', total > 0 && total === checked);
            }

            // Saat checkbox per-baris diklik / diubah
            $(document).on('change', '.book-checkbox', function() {
                updateSelection();
            });

            // Saat checkbox select-all di header diklik
            $('#select-all').on('click', function() {
                let isChecked = $(this).is(':checked');
                $('.book-checkbox').prop('checked', isChecked);
                updateSelection();
            });

            // Reset select-all ketika datatable berpindah halaman atau di-draw ulang
            table.on('draw', function() {
                updateSelection();
            });
        });
    </script>
@endpush
