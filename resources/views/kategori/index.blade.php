@extends('layouts.app')

@section('content')
    <style>
        h2,
        h5 {
            color: #2e59d9;
            font-weight: 700;
        }

        .card {
            border-radius: 1rem !important;
            border: none;
        }

        .btn-tambah {
            background-color: #2e59d9;
            color: white;
        }

        .btn-tambah:hover {
            background-color: #1b3bb5;
            color: white;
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
        <h2 class="">
            <i class="bi bi-tags me-2"></i> Daftar Kategori
        </h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="card mb-4 shadow-sm">
            <div class="card-body text-center">
                <h5 class="mb-3">
                    <i class="bi bi-pie-chart-fill me-2"></i> Distribusi Total Pengeluaran per Kategori
                </h5>
                <div style="max-width: 320px; margin: auto;">
                    <canvas id="kategoriChart" width="250" height="280"></canvas>
                </div>
            </div>
        </div>

        <div class="mb-3 d-flex justify-content-end">
            <a href="{{ route('kategori.create') }}" class="btn btn-tambah shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Kategori
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-primary text-center">
                        <tr>
                            <th style="width: 50px;">No</th>
                            <th class="text-start">Nama Kategori</th>
                            <th style="width: 160px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategoris as $index => $kategori)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-start">{{ $kategori->nama }}</td>
                                <td class="text-center">
                                    <a href="{{ route('kategori.edit', $kategori->id) }}"
                                        class="btn btn-sm btn-warning me-1">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center fst-italic text-muted">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const labels = {!! json_encode($labels) !!};
        const dataValues = {!! json_encode($data) !!};
        const total = dataValues.reduce((sum, val) => sum + val, 0);

        const kategoriChart = new Chart(document.getElementById('kategoriChart').getContext('2d'), {
            type: 'doughnut',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Total Pengeluaran',
                    data: dataValues,
                    backgroundColor: [
                        '#FF6384', '#36A2EB', '#FFCE56', '#4BC0C0', '#9966FF',
                        '#FF9F40', '#8E44AD', '#27AE60', '#F39C12', '#34495E'
                    ],
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                const value = context.raw;
                                const percentage = total > 0 ? ((value / total) * 100).toFixed(2) : 0;
                                return `${context.label}: Rp ${value.toLocaleString('id-ID')} (${percentage}%)`;
                            }
                        }
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    </script>
@endsection
