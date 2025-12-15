@extends('layouts.app')

@section('content')
    <style>
        .card-form {
            border: none;
            border-radius: 1rem;
            overflow: hidden;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.05);
        }

        .card-header-gradient {
            background: linear-gradient(135deg, #4e73df, #2e59d9);
            color: white;
            padding: 1.25rem 1.5rem;
            font-weight: 600;
            font-size: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .btn-primary {
            background-color: #4e73df;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2e59d9;
        }

        .btn-outline-secondary:hover {
            background-color: #f1f1f1;
        }

        input[type="file"] {
            padding: 0.45rem;
        }

        textarea {
            resize: vertical;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        @media (min-width: 768px) {
            .form-group-half {
                display: flex;
                gap: 1rem;
            }

            .form-group-half>div {
                flex: 1;
            }
        }
    </style>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-8">

                <div class="card card-form">
                    <div class="card-header-gradient">
                        <i class="bi bi-bookmark-plus-fill fs-4"></i> Tambah Wishlist
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('wishlist.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group-half">
                                <div class="form-group">
                                    <label for="nama_barang" class="form-label">Nama Barang</label>
                                    <input type="text" name="nama_barang" class="form-control"
                                        value="{{ old('nama_barang') }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="perkiraan_harga" class="form-label">Perkiraan Harga</label>
                                    <input type="number" name="perkiraan_harga" class="form-control"
                                        value="{{ old('perkiraan_harga') }}" required>
                                </div>
                            </div>

                            <div class="form-group-half">
                                <div class="form-group">
                                    <label for="uang_terkumpul" class="form-label">Uang Terkumpul</label>
                                    <input type="number" name="uang_terkumpul" class="form-control"
                                        value="{{ old('uang_terkumpul', 0) }}" min="0">
                                </div>
                                <div class="form-group">
                                    <label for="target_beli" class="form-label">Target Beli</label>
                                    <input type="date" name="target_beli" class="form-control"
                                        value="{{ old('target_beli') }}">
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="catatan" class="form-label">Catatan</label>
                                <textarea name="catatan" rows="3" class="form-control">{{ old('catatan') }}</textarea>
                            </div>

                            <div class="form-group">
                                <label for="gambar" class="form-label">Unggah Gambar</label>
                                <input type="file" name="gambar" class="form-control">
                                <small class="text-muted">Format: jpg, jpeg, png. Maksimal 2MB.</small>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('wishlist.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Simpan Wishlist
                                </button>
                            </div>

                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
