@extends('layouts.app')

@section('content')
    <div class="container">
        <h1 class="mb-4">Laporan Transaksi</h1>

        <form method="GET" action="{{ route('transaksi.index') }}" class="row g-3 mb-4">
            <div class="col-md-3">
                <input type="date" name="tanggal_mulai" value="{{ request('tanggal_mulai') }}" class="form-control"
                    placeholder="Tanggal Mulai">
            </div>
            <div class="col-md-3">
                <input type="date" name="tanggal_selesai" value="{{ request('tanggal_selesai') }}" class="form-control"
                    placeholder="Tanggal Selesai">
            </div>
            <div class="col-md-4">
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                    placeholder="Cari judul atau keterangan">
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary w-100">Filter</button>
                <a href="{{ route('transaksi.index') }}" class="btn btn-secondary w-100">Reset</a>
            </div>
        </form>

        <div class="mb-3">
            <a href="{{ route('transaksi.exportPdfGabungan', request()->query()) }}" class="btn btn-danger">Export PDF</a>
            <a href="{{ route('transaksi.exportExcelGabungan', request()->query()) }}" class="btn btn-success">Export
                Excel</a>
        </div>

        <table class="table table-bordered">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Jenis</th>
                    <th>Tanggal</th>
                    <th>Jumlah</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($data as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->judul }}</td>
                        <td>
                            <span class="badge bg-{{ $item->jenis === 'pemasukan' ? 'success' : 'danger' }}">
                                {{ ucfirst($item->jenis) }}
                            </span>
                        </td>
                        <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                        <td>Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                        <td>{{ $item->keterangan }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data transaksi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-4">
            <div class="alert alert-success">Total Pemasukan: <strong>Rp
                    {{ number_format($total_pemasukan, 0, ',', '.') }}</strong></div>
            <div class="alert alert-danger">Total Pengeluaran: <strong>Rp
                    {{ number_format($total_pengeluaran, 0, ',', '.') }}</strong></div>
            <div class="alert alert-info">Saldo: <strong>Rp {{ number_format($saldo, 0, ',', '.') }}</strong></div>
        </div>
    </div>
@endsection
