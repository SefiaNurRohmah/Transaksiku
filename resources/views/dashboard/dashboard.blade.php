@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h1 class="bi bi-speedometer2">Informasi Keuangan</h1>

        {{-- Ringkasan --}}
        <div class="row">
            <div class="col-md-4 mb-3">
                <div class="card shadow rounded-4 border-0 bg-success text-white">
                    <div class="card-body">
                        <h5><i class="bi bi-cash-stack me-2"></i>Total Pemasukan</h5>
                        <h3 class="fw-semibold">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow rounded-4 border-0 bg-danger text-white">
                    <div class="card-body">
                        <h5><i class="bi bi-cart-dash me-2"></i>Total Pengeluaran</h5>
                        <h3 class="fw-semibold">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow rounded-4 border-0 bg-primary text-white">
                    <div class="card-body">
                        <h5><i class="bi bi-wallet2 me-2"></i>Saldo</h5>
                        <h3 class="fw-semibold">Rp {{ number_format($saldo, 0, ',', '.') }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Filter --}}
        <form method="GET" action="{{ route('dashboard') }}" class="row g-3 mb-5">
            <div class="col-md-4">
                <label for="tanggal_awal" class="form-label">Dari Tanggal</label>
                <input type="date" id="tanggal_awal" name="tanggal_awal" class="form-control shadow-sm"
                    value="{{ request('tanggal_awal') }}">
            </div>
            <div class="col-md-4">
                <label for="tanggal_akhir" class="form-label">Sampai Tanggal</label>
                <input type="date" id="tanggal_akhir" name="tanggal_akhir" class="form-control shadow-sm"
                    value="{{ request('tanggal_akhir') }}">
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 shadow"><i class="bi bi-filter me-1"></i> Filter</button>
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <a href="{{ route('dashboard') }}" class="btn btn-dark w-100 shadow"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset</a>
            </div>
        </form>

        {{-- Grafik --}}
        <div class="card shadow-sm rounded-4 mb-5 p-4">
            <h5 class="mb-3 fw-bold">📈 Grafik 7 Hari Terakhir</h5>
            <canvas id="grafikMingguan" height="200"></canvas>
        </div>

        <div class="card shadow-sm rounded-4 mb-5 p-4">
            <h5 class="mb-3 fw-bold">📅 Grafik Bulanan (12 Bulan Terakhir)</h5>
            <canvas id="grafikBulanan" height="200"></canvas>
        </div>

        {{-- Transaksi Terbaru --}}
        <div class="card shadow-sm rounded-4 p-4">
            <h5 class="mb-4 fw-bold">🕒 Transaksi Terakhir</h5>
            <div class="row">
                <div class="col-md-6">
                    <h6 class="text-success"><i class="bi bi-arrow-down-circle-fill me-1"></i> Pemasukan Terbaru</h6>
                    <ul class="list-group">
                        @forelse ($latestPemasukan as $pemasukan)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $pemasukan->keterangan }}</strong><br>
                                    <small class="text-muted">{{ $pemasukan->created_at->format('d M Y H:i') }}</small>
                                </div>
                                <span class="badge rounded-pill bg-success fs-6">+Rp {{ number_format($pemasukan->jumlah, 0, ',', '.') }}</span>
                            </li>
                        @empty
                            <li class="list-group-item">Tidak ada data pemasukan.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="col-md-6">
                    <h6 class="text-danger"><i class="bi bi-arrow-up-circle-fill me-1"></i> Pengeluaran Terbaru</h6>
                    <ul class="list-group">
                        @forelse ($latestPengeluaran as $pengeluaran)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <strong>{{ $pengeluaran->keterangan }}</strong><br>
                                    <small class="text-muted">{{ $pengeluaran->created_at->format('d M Y H:i') }}</small>
                                </div>
                                <span class="badge rounded-pill bg-danger fs-6">-Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</span>
                            </li>
                        @empty
                            <li class="list-group-item">Tidak ada data pengeluaran.</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const ctxMingguan = document.getElementById('grafikMingguan').getContext('2d');
        new Chart(ctxMingguan, {
            type: 'bar',
            data: {
                labels: @json(collect($weeklyData)->pluck('tanggal')),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json(collect($weeklyData)->pluck('pemasukan')),
                        backgroundColor: 'rgba(54, 162, 235, 0.7)'
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json(collect($weeklyData)->pluck('pengeluaran')),
                        backgroundColor: 'rgba(255, 99, 132, 0.7)'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });

        const ctxBulanan = document.getElementById('grafikBulanan').getContext('2d');
        new Chart(ctxBulanan, {
            type: 'line',
            data: {
                labels: @json(collect($monthlyData)->pluck('bulan')),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json(collect($monthlyData)->pluck('pemasukan')),
                        borderColor: 'rgba(54, 162, 235, 0.9)',
                        backgroundColor: 'rgba(54, 162, 235, 0.3)',
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json(collect($monthlyData)->pluck('pengeluaran')),
                        borderColor: 'rgba(255, 99, 132, 0.9)',
                        backgroundColor: 'rgba(255, 99, 132, 0.3)',
                        fill: true,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return 'Rp ' + value.toLocaleString('id-ID');
                            }
                        }
                    }
                }
            }
        });
    </script>
@endsection
