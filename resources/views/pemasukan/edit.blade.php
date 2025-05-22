@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h3>Edit Pemasukan</h3>

    <form action="{{ route('pemasukan.update', $pemasukan->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" value="{{ $pemasukan->judul }}" required>
        </div>
        <div class="mb-3">
            <label>Jumlah</label>
            <input type="number" name="jumlah" class="form-control" value="{{ $pemasukan->jumlah }}" required>
        </div>
        <div class="mb-3">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" value="{{ $pemasukan->tanggal }}" required>
        </div>
        <div class="mb-3">
            <label>Keterangan</label>
            <textarea name="keterangan" class="form-control">{{ $pemasukan->keterangan }}</textarea>
        </div>
        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('pemasukan.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
