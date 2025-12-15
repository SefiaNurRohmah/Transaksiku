@extends('layouts.app')

@section('content')
    <style>
        h2 {
            color: #2e59d9;
            font-weight: 700;
        }

        .card-wishlist {
            border-radius: 0.75rem;
            transition: 0.3s;
            border: 1px solid #e1e1e1;
        }

        .card-wishlist:hover {
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            transform: translateY(-3px);
        }

        .card-img-top {
            border-top-left-radius: 0.75rem;
            border-top-right-radius: 0.75rem;
        }

        .btn-edit,
        .btn-delete {
            width: 40px;
            height: 40px;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 1rem;
            border-radius: 6px;
            border: none;
        }

        .btn-edit {
            background-color: #ffc107;
            color: #000;
        }

        .btn-edit:hover {
            background-color: #e0a800;
        }

        .btn-delete {
            background-color: #dc3545;
            color: #fff;
        }

        .btn-delete:hover {
            background-color: #c82333;
        }

        .progress {
            height: 18px;
            border-radius: 10px;
        }

        .progress-bar {
            font-size: 0.8rem;
        }

        .btn-tambah {
            background-color: #2e59d9;
            color: #fff;
            border: none;
        }

        .btn-tambah:hover {
            background-color: #1b3bb5;
            color: #fff;
        }

        .wishlist-controls {
            display: flex;
            gap: 0.5rem;
        }
    </style>

    <div class="container mt-4">
        <h2 class="mb-4">
            <i class="bi bi-heart-fill me-2"></i> Wishlist Saya
        </h2>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
            </div>
        @endif

        <div class="mb-3 d-flex justify-content-end">
            <a href="{{ route('wishlist.create') }}" class="btn btn-tambah shadow-sm">
                <i class="bi bi-plus-circle me-1"></i> Tambah Wishlist
            </a>
        </div>

        <div class="row">
            @forelse($wishlists as $item)
                <div class="col-md-4 mb-4">
                    <div class="card card-wishlist h-100">
                        @if ($item->gambar)
                            <img src="{{ asset('storage/' . $item->gambar) }}" class="card-img-top"
                                style="height: 200px; object-fit: cover;" alt="{{ $item->nama_barang }}">
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h5 class="fw-bold text-primary">{{ $item->nama_barang }}</h5>

                            <div class="mb-2">
                                <small class="text-muted d-block">Harga Target:</small>
                                <strong class="d-block mb-1">Rp
                                    {{ number_format($item->perkiraan_harga, 0, ',', '.') }}</strong>

                                <small class="text-muted d-block">Uang Terkumpul:</small>
                                <strong class="d-block mb-1">Rp
                                    {{ number_format($item->uang_terkumpul, 0, ',', '.') }}</strong>
                            </div>

                            @php
                                $persen =
                                    $item->perkiraan_harga > 0
                                        ? min(100, round(($item->uang_terkumpul / $item->perkiraan_harga) * 100, 2))
                                        : 0;
                            @endphp
                            <div class="progress mb-2">
                                <div class="progress-bar bg-success text-white fw-semibold"
                                    style="width: {{ $persen }}%;">
                                    {{ $persen }}%
                                </div>
                            </div>

                            @if ($item->catatan)
                                <p class="text-muted small fst-italic mt-1">{{ $item->catatan }}</p>
                            @endif

                            <div class="mt-auto pt-3 wishlist-controls border-top">
                                <a href="{{ route('wishlist.edit', $item->id) }}" class="btn btn-edit" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                                <form action="{{ route('wishlist.destroy', $item->id) }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-delete" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted fst-italic">Belum ada wishlist yang ditambahkan.</p>
            @endforelse
        </div>
    </div>
@endsection
