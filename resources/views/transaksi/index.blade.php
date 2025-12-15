@extends('layouts.app')

@section('content')
    <style>
        body {
            background-color: #f9fafb;
        }

        h2 {
            color: #2563eb;
        }

        .card {
            border-radius: 1rem !important;
            border: none;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .form-label {
            font-weight: 500;
            color: #475569;
        }

        .btn-primary {
            background-color: #2563eb;
            border: none;
        }

        .btn-primary:hover {
            background-color: #1e40af;
        }

        .btn-outline-secondary:hover {
            background-color: #f1f5f9;
        }

        .table thead th {
            background-color: #eff6ff;
            color: #334155;
        }

        .table-hover tbody tr:hover {
            background-color: #f1f5f9;
        }

        .alert {
            border-radius: 0.75rem;
        }

        .badge-success {
            background-color: #16a34a !important;
        }

        .badge-danger {
            background-color: #dc2626 !important;
        }

        .alert-icon {
            font-size: 1.2rem;
            vertical-align: middle;
        }
    </style>

    <div class="container py-4">
        <h2 class="mb-4 fw-bold">
            <i class="bi bi-list-ul me-2"></i> Laporan Transaksi
        </h2>

        <div class="card mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('transaksi.index') }}">
                    <div class="row gy-3 gx-3 align-items-end">
                        <div class="col-md-3">
                            <label for="tanggal_mulai" class="form-label">Tanggal Mulai</label>
                            <input type="date" name="tanggal_mulai" id="tanggal_mulai" class="form-control"
                                value="{{ request('tanggal_mulai') }}">
                        </div>
                        <div class="col-md-3">
                            <label for="tanggal_selesai" class="form-label">Tanggal Selesai</label>
                            <input type="date" name="tanggal_selesai" id="tanggal_selesai" class="form-control"
                                value="{{ request('tanggal_selesai') }}">
                        </div>
                        <div class="col-md-4">
                            <label for="search" class="form-label">Pencarian</label>
                            <input type="text" name="search" id="search" class="form-control"
                                placeholder="Cari judul atau keterangan..." value="{{ request('search') }}">
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <button type="submit" class="btn btn-primary w-100 shadow-sm">
                                <i class="bi bi-funnel me-1"></i> Filter
                            </button>
                            <a href="{{ route('transaksi.index') }}" class="btn btn-outline-secondary w-100 shadow-sm">
                                <i class="bi bi-arrow-clockwise me-1"></i> Reset
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="mb-3 d-flex gap-2">
            <a href="{{ route('transaksi.exportPdfGabungan', request()->query()) }}" class="btn btn-danger shadow-sm">
                <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
            </a>
            <a href="{{ route('transaksi.exportExcelGabungan', request()->query()) }}" class="btn btn-success shadow-sm">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
        </div>

        <div class="card">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="text-center">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th class="text-start">Judul</th>
                            <th style="width: 100px;">Jenis</th>
                            <th style="width: 120px;">Tanggal</th>
                            <th style="min-width: 160px;" class="text-end">Jumlah</th>
                            <th class="text-start">Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $index => $item)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-start">{{ $item->judul }}</td>
                                <td class="text-center">
                                    <span
                                        class="badge rounded-pill bg-{{ $item->jenis === 'pemasukan' ? 'success' : 'danger' }}">
                                        {{ ucfirst($item->jenis) }}
                                    </span>
                                </td>
                                <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                                <td
                                    class="text-end fw-semibold text-{{ $item->jenis === 'pemasukan' ? 'success' : 'danger' }}">
                                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="text-start">{{ $item->keterangan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center fst-italic text-muted">Tidak ada data transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4">
            <div class="alert alert-success d-flex align-items-center">
                <i class="bi bi-arrow-down-circle-fill me-2 alert-icon"></i>
                Total Pemasukan: <strong class="ms-1">Rp {{ number_format($total_pemasukan, 0, ',', '.') }}</strong>
            </div>
            <div class="alert alert-danger d-flex align-items-center">
                <i class="bi bi-arrow-up-circle-fill me-2 alert-icon"></i>
                Total Pengeluaran: <strong class="ms-1">Rp {{ number_format($total_pengeluaran, 0, ',', '.') }}</strong>
            </div>
            <div class="alert alert-info d-flex align-items-center">
                <i class="bi bi-wallet2 me-2 alert-icon"></i>
                Saldo: <strong class="ms-1">Rp {{ number_format($saldo, 0, ',', '.') }}</strong>
            </div>
        </div>
    </div>
@endsection
