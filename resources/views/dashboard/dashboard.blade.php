@extends('layouts.app')

@section('content')
    <style>
        body {
            background-color: #f9fafb;
        }

        .summary-card {
            border: none;
            border-radius: 1rem;
            background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        .summary-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.08);
        }

        .summary-icon {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            background: #e0e7ff;
        }

        .chart-card canvas {
            background: transparent;
        }

        .transaction-item {
            border-left: 4px solid transparent;
            border-radius: 0.5rem;
            padding: 0.75rem;
            transition: background 0.2s ease;
        }

        .transaction-item:hover {
            background-color: #f1f5f9;
        }

        .transaction-item.pemasukan {
            border-color: #16a34a;
        }

        .transaction-item.pengeluaran {
            border-color: #dc2626;
        }

        .card {
            border-radius: 1rem !important;
            border: none;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background: #f8fafc;
            font-weight: 600;
            font-size: 1rem;
        }
    </style>

    <div class="container py-4">
        <h1 class="mb-4 fw-bold text-primary">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard Keuangan
        </h1>

        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card summary-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="summary-icon bg-primary text-white me-3">
                            <i class="bi bi-cash-stack"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Pemasukan</div>
                            <div class="fw-bold text-primary fs-5">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card summary-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="summary-icon bg-danger text-white me-3">
                            <i class="bi bi-cart-dash"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Total Pengeluaran</div>
                            <div class="fw-bold text-danger fs-5">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card summary-card p-3">
                    <div class="d-flex align-items-center">
                        <div class="summary-icon bg-success text-white me-3">
                            <i class="bi bi-wallet2"></i>
                        </div>
                        <div>
                            <div class="text-muted small">Saldo</div>
                            <div class="fw-bold text-success fs-5">Rp {{ number_format($saldo, 0, ',', '.') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-5 p-3 p-md-4">
            <form method="GET" action="{{ route('dashboard') }}" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="tanggal_awal" class="form-label">Dari Tanggal</label>
                    <input type="date" id="tanggal_awal" name="tanggal_awal" class="form-control"
                        value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-4">
                    <label for="tanggal_akhir" class="form-label">Sampai Tanggal</label>
                    <input type="date" id="tanggal_akhir" name="tanggal_akhir" class="form-control"
                        value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-filter me-1"></i> Filter
                    </button>
                </div>
                <div class="col-md-2 d-grid">
                    <a href="{{ route('dashboard') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-lg-6">
                <div class="card p-4">
                    <h6 class="fw-semibold mb-3"><i class="bi bi-bar-chart-line me-1"></i> Grafik 7 Hari Terakhir</h6>
                    <canvas id="grafikMingguan" height="200"></canvas>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card p-4">
                    <h6 class="fw-semibold mb-3"><i class="bi bi-calendar3 me-1"></i> Grafik Bulanan</h6>
                    <canvas id="grafikBulanan" height="200"></canvas>
                </div>
            </div>
        </div>

        <div class="card p-4">
            <h6 class="fw-semibold mb-4"><i class="bi bi-clock-history me-1"></i> Transaksi Terbaru</h6>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <i class="bi bi-arrow-down-circle-fill text-success me-2"></i> Pemasukan
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse ($latestPemasukan as $pemasukan)
                                <div class="list-group-item transaction-item pemasukan">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong>{{ $pemasukan->judul }}</strong>
                                            <div class="small text-muted">{{ $pemasukan->keterangan }}</div>
                                            <div class="small text-muted">{{ $pemasukan->created_at->format('d M Y H:i') }}</div>
                                        </div>
                                        <span class="text-success fw-bold">+Rp {{ number_format($pemasukan->jumlah, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-muted text-center">Belum ada data pemasukan.</div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card shadow-sm">
                        <div class="card-header">
                            <i class="bi bi-arrow-up-circle-fill text-danger me-2"></i> Pengeluaran
                        </div>
                        <div class="list-group list-group-flush">
                            @forelse ($latestPengeluaran as $pengeluaran)
                                <div class="list-group-item transaction-item pengeluaran">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong>{{ $pengeluaran->judul }}</strong>
                                            <div class="small text-muted">{{ $pengeluaran->keterangan }}</div>
                                            <div class="small text-muted">{{ $pengeluaran->created_at->format('d M Y H:i') }}</div>
                                        </div>
                                        <span class="text-danger fw-bold">-Rp {{ number_format($pengeluaran->jumlah, 0, ',', '.') }}</span>
                                    </div>
                                </div>
                            @empty
                                <div class="list-group-item text-muted text-center">Belum ada data pengeluaran.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Chart.js --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        new Chart(document.getElementById('grafikMingguan').getContext('2d'), {
            type: 'bar',
            data: {
                labels: @json(collect($weeklyData)->pluck('tanggal')),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json(collect($weeklyData)->pluck('pemasukan')),
                        backgroundColor: '#2563eb'
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json(collect($weeklyData)->pluck('pengeluaran')),
                        backgroundColor: '#dc2626'
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => 'Rp ' + value.toLocaleString('id-ID')
                        }
                    }
                }
            }
        });

        new Chart(document.getElementById('grafikBulanan').getContext('2d'), {
            type: 'line',
            data: {
                labels: @json(collect($monthlyData)->pluck('bulan')),
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: @json(collect($monthlyData)->pluck('pemasukan')),
                        borderColor: '#2563eb',
                        backgroundColor: 'rgba(37, 99, 235, 0.2)',
                        tension: 0.4,
                        fill: true
                    },
                    {
                        label: 'Pengeluaran',
                        data: @json(collect($monthlyData)->pluck('pengeluaran')),
                        borderColor: '#dc2626',
                        backgroundColor: 'rgba(220, 38, 38, 0.2)',
                        tension: 0.4,
                        fill: true
                    }
                ]
            },
            options: {
                responsive: true,
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: value => 'Rp ' + value.toLocaleString('id-ID')
                        }
                    }
                }
            }
        });
    </script>
@endsection
