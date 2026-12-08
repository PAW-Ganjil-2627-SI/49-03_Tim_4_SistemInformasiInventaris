@extends('layouts.app')

@section('title', $barang->exists ? 'Edit Katalog Barang' : 'Tambah Katalog Barang')
@section('subtitle', $barang->exists ? 'Edit Data Katalog Barang' : 'Tambah Data Katalog Barang')

@section('content')
    @if ($errors->any())
        <div class="error-box">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ $barang->exists ? route('barang.update', $barang) : route('barang.store') }}">
        @csrf
        @if ($barang->exists)
            @method('PUT')
        @endif

        @foreach (['kode_barang' => 'Kode Barang', 'nama_barang' => 'Nama Barang', 'kategori' => 'Kategori'] as $field => $label)
            <div class="form-group">
                <label for="{{ $field }}">{{ $label }}</label>
                <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $barang->$field) }}" required>
            </div>
        @endforeach

        <div class="form-group">
            <label for="spesifikasi">Spesifikasi Teknis</label>
            <textarea id="spesifikasi" name="spesifikasi" rows="3">{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
        </div>

        <div class="form-group">
            <label for="satuan_unit">Satuan</label>
            <input type="text" id="satuan_unit" name="satuan_unit" value="{{ old('satuan_unit', $barang->satuan_unit) }}" required>
        </div>

        <div class="actions">
            <button type="submit" class="btn-simpan {{ $barang->exists ? 'btn-update' : '' }}">
                {{ $barang->exists ? 'Simpan Perubahan' : 'Simpan Barang' }}
            </button>
            <a href="{{ route('barang.index') }}" class="btn-kembali">Kembali</a>
        </div>
    </form>
@endsection