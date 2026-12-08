@extends('layouts.app')

@section('title', $barang->exists ? 'Edit Katalog Barang' : 'Tambah Katalog Barang')

@section('content')
    <div class="form-container">
        <h2>{{ $barang->exists ? 'Edit Data Katalog Barang' : 'Tambah Data Katalog Barang' }}</h2>

        <form method="POST" action="{{ $barang->exists ? route('barang.update', $barang) : route('barang.store') }}">
            @csrf
            @if ($barang->exists)
                @method('PUT')
            @endif

            @foreach (['kode_barang' => 'Kode Barang', 'nama_barang' => 'Nama Barang', 'kategori' => 'Kategori'] as $field => $label)
                <div class="form-group">
                    <label for="{{ $field }}">{{ $label }}</label>
                    <input type="text" id="{{ $field }}" name="{{ $field }}" class="form-control"
                           value="{{ old($field, $barang->$field) }}" {{ $barang->exists && $field === 'kode_barang' ? 'readonly' : 'required' }}>
                    @error($field)
                        <div class="field-error">{{ $message }}</div>
                    @enderror
                </div>
            @endforeach

            <div class="form-group">
                <label for="spesifikasi">Spesifikasi Teknis</label>
                <textarea id="spesifikasi" name="spesifikasi" rows="3" class="form-control">{{ old('spesifikasi', $barang->spesifikasi) }}</textarea>
                @error('spesifikasi')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="satuan_unit">Satuan</label>
                <input type="text" id="satuan_unit" name="satuan_unit" class="form-control"
                       value="{{ old('satuan_unit', $barang->satuan_unit) }}" required>
                @error('satuan_unit')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-save">
                    {{ $barang->exists ? 'Simpan Perubahan' : 'Simpan Barang' }}
                </button>
                <a href="{{ route('barang.index') }}" class="btn btn-cancel">Kembali</a>
            </div>
        </form>
    </div>
@endsection
