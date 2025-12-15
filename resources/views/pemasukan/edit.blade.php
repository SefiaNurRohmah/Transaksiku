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
                        <i class="bi bi-pencil-square fs-4"></i> Edit Pemasukan
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('pemasukan.update', $pemasukan->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group-half">
                                <div class="form-group">
                                    <label for="judul" class="form-label">Judul</label>
                                    <input type="text" name="judul" id="judul" class="form-control"
                                        value="{{ old('judul', $pemasukan->judul) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="jumlah" class="form-label">Jumlah</label>
                                    <input type="number" name="jumlah" id="jumlah" class="form-control"
                                        value="{{ old('jumlah', $pemasukan->jumlah) }}" required>
                                </div>
                            </div>

                            <div class="form-group-half">
                                <div class="form-group">
                                    <label for="tanggal" class="form-label">Tanggal</label>
                                    <input type="date" name="tanggal" id="tanggal" class="form-control"
                                        value="{{ old('tanggal', $pemasukan->tanggal->format('Y-m-d')) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="kategori_id" class="form-label">Kategori</label>
                                    <select name="kategori_id" id="kategori_id" class="form-select" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($kategoris as $kategori)
                                            <option value="{{ $kategori->id }}"
                                                {{ old('kategori_id', $pemasukan->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                                {{ $kategori->nama }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <textarea name="keterangan" id="keterangan" rows="3" class="form-control"
                                    placeholder="Tambahkan keterangan jika perlu">{{ old('keterangan', $pemasukan->keterangan) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('pemasukan.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle"></i> Update Pemasukan
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
