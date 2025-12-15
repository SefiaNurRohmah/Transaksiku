@extends('layouts.app')

@section('content')
    <style>
        h2 {
            color: #2e59d9;
            font-weight: 700;
        }

        h4 {
            font-weight: 600;
            color: #333;
        }

        .btn-tambah {
            background-color: #2e59d9;
            color: white;
            border: none;
        }

        .btn-tambah:hover {
            background-color: #1b3bb5;
            color: white;
        }

        .card-anggaran {
            border-radius: 1rem;
            border: none;
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.05);
        }

        .progress-bar {
            font-size: 0.75rem;
            font-weight: 600;
        }

        .btn-warning,
        .btn-danger {
            width: 40px;
            height: 40px;
            padding: 0;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .btn-warning {
            background-color: #ffc107;
            border: none;
            color: #000;
        }

        .btn-warning:hover {
            background-color: #e0a800;
        }

        .btn-danger {
            background-color: #dc3545;
            border: none;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c82333;
        }

        .badge {
            font-size: 0.75rem;
        }
    </style>

    <div class="container mt-4">
        <h2 class="mb-4">
            <i class="bi bi-journal-text me-2"></i> Manajemen Anggaran
        </h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="mb-3 d-flex justify-content-end">
            <a href="{{ route('anggaran.create') }}" class="btn btn-tambah shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Anggaran
            </a>
        </div>

        @if ($anggarans->isEmpty())
            <div class="alert alert-info">Belum ada data anggaran yang ditambahkan.</div>
        @else
            <div class="row g-4">
                @foreach ($anggarans as $item)
                    @php
                        $total = $item->totalPengeluaran();
                        $percent = $item->persentaseRealisasi();
                    @endphp
                    <div class="col-lg-6">
                        <div class="card card-anggaran">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div>
                                        <h4 class="mb-1">
                                            <i class="bi bi-cash-coin text-success me-2"></i>{{ $item->nama }}
                                        </h4>
                                        <span class="badge bg-secondary">{{ ucfirst($item->kategori) }}</span>
                                        <span class="badge bg-light text-dark border">{{ ucfirst($item->jenis) }}</span>
                                    </div>
                                    <div class="text-end">
                                        <small class="text-muted">
                                            {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d M Y') }} -
                                            {{ \Carbon\Carbon::parse($item->tanggal_selesai)->format('d M Y') }}
                                        </small>
                                    </div>
                                </div>

                                <hr>

                                <div class="mb-2">
                                    <span class="text-muted">Target:</span>
                                    <strong>Rp {{ number_format($item->target, 0, ',', '.') }}</strong>
                                </div>
                                <div class="mb-2">
                                    <span class="text-muted">Terealisasi:</span>
                                    <strong>Rp {{ number_format($item->terealisasi, 0, ',', '.') }}</strong>
                                </div>

                                @php
                                    $barColor = 'bg-success';
                                    if ($percent >= 90) {
                                        $barColor = 'bg-danger';
                                    } elseif ($percent >= 50) {
                                        $barColor = 'bg-warning';
                                    }
                                @endphp

                                <div class="progress mb-2 rounded-pill" style="height: 14px;">
                                    <div class="progress-bar {{ $barColor }}" role="progressbar"
                                        style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}"
                                        aria-valuemin="0" aria-valuemax="100">
                                        {{ $percent }}%
                                    </div>
                                </div>


                                @if ($item->catatan)
                                    <div class="mt-2">
                                        <i class="bi bi-chat-left-dots text-muted me-1"></i>
                                        <small class="text-muted fst-italic">{{ $item->catatan }}</small>
                                    </div>
                                @endif

                                <div class="d-flex justify-content-end mt-3 gap-2">
                                    <a href="{{ route('anggaran.edit', $item->id) }}" class="btn btn-warning"
                                        title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>
                                    <form action="{{ route('anggaran.destroy', $item->id) }}" method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus anggaran ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-danger" title="Hapus">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
