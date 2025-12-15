@extends('layouts.app')

@section('content')
    <style>
        h2 {
            color: #2e59d9;
        }

        .card {
            border-radius: 1rem !important;
            border: none;
        }

        .form-label {
            font-weight: 500;
            color: #495057;
        }

        .btn-primary {
            background-color: #2e59d9;
            border: none;
        }

        .btn-primary:hover {
            background-color: #1b3bb5;
        }

        .btn-outline-secondary:hover {
            background-color: #e2e6ea;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .btn-tambah {
            background-color: #2e59d9;
            color: white;
        }

        .btn-tambah:hover {
            background-color: #1b3bb5;
            color: white;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5ff;
        }

        thead.table-primary {
            background-color: #2e59d9 !important;
            color: white;
        }

        .alert {
            border-radius: 0.75rem;
        }
    </style>

    <div class="container mt-4">
        <h2 class="mb-4 fw-bold">
            <i class="bi bi-cart-dash me-2"></i> Daftar Pengeluaran
        </h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="alert alert-danger">
            <i class="bi bi-wallet2 me-2"></i>
            Total Pengeluaran: <strong>Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</strong>
        </div>

        <div class="card mb-3 shadow-sm">
            <div class="card-body">
                <form method="GET" action="{{ route('pengeluaran.index') }}" class="row g-2 align-items-end">
                    <div class="col-md-8">
                        <label for="search" class="form-label">Pencarian</label>
                        <input type="text" id="search" name="search" class="form-control"
                            placeholder="Cari judul atau keterangan..." value="{{ request('search') }}">
                    </div>
                    <div class="col-md-2 d-grid">
                        <label class="form-label invisible">Cari</label>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Cari
                        </button>
                    </div>
                    <div class="col-md-2 d-grid">
                        <label class="form-label invisible">Reset</label>
                        <a href="{{ route('pengeluaran.index') }}" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-clockwise me-1"></i> Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <div class="mb-3 d-flex justify-content-end">
            <a href="{{ route('pengeluaran.create') }}" class="btn btn-tambah shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Pengeluaran
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th class="text-start">Judul</th>
                            <th class="text-start">Jumlah</th>
                            <th class="text-start">Kategori</th>
                            <th class="text-start">Keterangan</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pengeluaran as $item)
                            <tr>
                                <td class="text-start">{{ $item->judul }}</td>
                                <td class="text-start text-danger fw-semibold">
                                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="text-start">{{ $item->kategori->nama ?? '-' }}</td>
                                <td class="text-start">{{ $item->keterangan ?? '-' }}</td>
                                <td class="text-center">
                                    <a href="{{ route('pengeluaran.edit', $item->id) }}"
                                        class="btn btn-sm btn-warning me-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('pengeluaran.destroy', $item->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-sm btn-danger"
                                            onclick="return confirm('Yakin ingin menghapus?')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center fst-italic text-muted">Belum ada data pengeluaran.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
