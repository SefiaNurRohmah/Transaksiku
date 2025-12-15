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

        .form-control,
        .form-select,
        textarea {
            border-radius: 0.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        @media (min-width: 768px) {
            .form-row {
                display: flex;
                gap: 1rem;
            }

            .form-row>div {
                flex: 1;
            }
        }
    </style>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-9">
                <div class="card card-form">
                    <div class="card-header-gradient">
                        <i class="bi bi-pencil-square fs-4"></i> Edit Anggaran
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('anggaran.update', $anggaran->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="nama" class="form-label">Nama Anggaran</label>
                                    <input type="text" name="nama" class="form-control"
                                        value="{{ old('nama', $anggaran->nama) }}" required>
                                </div>

                                <div class="form-group">
                                    <label for="kategori" class="form-label">Kategori</label>
                                    <input type="text" name="kategori" class="form-control"
                                        value="{{ old('kategori', $anggaran->kategori) }}" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="jenis" class="form-label">Jenis Anggaran</label>
                                    <select name="jenis" class="form-select" required>
                                        <option value="mingguan"
                                            {{ old('jenis', $anggaran->jenis) == 'mingguan' ? 'selected' : '' }}>Mingguan
                                        </option>
                                        <option value="bulanan"
                                            {{ old('jenis', $anggaran->jenis) == 'bulanan' ? 'selected' : '' }}>Bulanan
                                        </option>
                                        <option value="tahunan"
                                            {{ old('jenis', $anggaran->jenis) == 'tahunan' ? 'selected' : '' }}>Tahunan
                                        </option>
                                    </select>
                                </div>

                                <div class="form-group">
                                    <label for="target" class="form-label">Target (Rp)</label>
                                    <input type="number" name="target" class="form-control"
                                        value="{{ old('target', $anggaran->target) }}" required>
                                </div>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                                    <input type="date" name="tanggal_mulai" class="form-control"
                                        value="{{ old('tanggal_mulai', \Carbon\Carbon::parse($anggaran->tanggal_mulai)->format('Y-m-d')) }}"
                                        required>
                                </div>

                                <div class="form-group">
                                    <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                                    <input type="date" name="tanggal_selesai" class="form-control"
                                        value="{{ old('tanggal_selesai', \Carbon\Carbon::parse($anggaran->tanggal_selesai)->format('Y-m-d')) }}"
                                        required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="terealisasi" class="form-label">Terealisasi (Rp)</label>
                                <input type="number" name="terealisasi" class="form-control" min="0"
                                    value="{{ old('terealisasi', $anggaran->terealisasi ?? 0) }}">
                                <small class="text-muted">Kosongkan jika ingin dihitung otomatis dari pengeluaran.</small>
                            </div>

                            <div class="form-group">
                                <label for="catatan" class="form-label">Catatan</label>
                                <textarea name="catatan" class="form-control" rows="3">{{ old('catatan', $anggaran->catatan) }}</textarea>
                            </div>

                            <div class="d-flex justify-content-between mt-4">
                                <a href="{{ route('anggaran.index') }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left-circle me-1"></i> Kembali
                                </a>
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle me-1"></i> Update Anggaran
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
