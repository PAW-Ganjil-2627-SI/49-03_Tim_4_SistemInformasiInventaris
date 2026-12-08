@extends('layouts.app')

@section('title', isset($kendaraan) ? 'Edit Kendaraan' : 'Tambah Kendaraan')

@section('content')
    <div class="form-container">
        <h2>{{ isset($kendaraan) ? 'Edit' : 'Tambah' }} Kendaraan</h2>

        <form method="POST" action="{{ isset($kendaraan) ? route('kendaraan.update', $kendaraan->id) : route('kendaraan.store') }}">
            @csrf
            @if (isset($kendaraan))
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="jenis_kendaraan">Jenis Kendaraan</label>
                <select id="jenis_kendaraan" name="jenis_kendaraan" class="form-control" required>
                    @foreach (['Forklift', 'Troli', 'Pick-up'] as $jenis)
                        <option value="{{ $jenis }}" {{ old('jenis_kendaraan', $kendaraan->jenis_kendaraan ?? '') == $jenis ? 'selected' : '' }}>
                            {{ $jenis }}
                        </option>
                    @endforeach
                </select>
                @error('jenis_kendaraan')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="nama_kendaraan">Nama Kendaraan</label>
                <input type="text" id="nama_kendaraan" name="nama_kendaraan" class="form-control"
                       value="{{ old('nama_kendaraan', $kendaraan->nama_kendaraan ?? '') }}" required>
                @error('nama_kendaraan')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="nomor_seri">Nomor Seri</label>
                <input type="text" id="nomor_seri" name="nomor_seri" class="form-control"
                       value="{{ old('nomor_seri', $kendaraan->nomor_seri ?? '') }}" required>
                @error('nomor_seri')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="kondisi">Kondisi</label>
                <select id="kondisi" name="kondisi" class="form-control" required>
                    @foreach (['Baik', 'Perlu Perbaikan', 'Rusak'] as $kondisi)
                        <option value="{{ $kondisi }}" {{ old('kondisi', $kendaraan->kondisi ?? '') == $kondisi ? 'selected' : '' }}>
                            {{ $kondisi }}
                        </option>
                    @endforeach
                </select>
                @error('kondisi')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="perawatan_terakhir">Perawatan Terakhir</label>
                <input type="date" id="perawatan_terakhir" name="perawatan_terakhir" class="form-control"
                       value="{{ old('perawatan_terakhir', $kendaraan->perawatan_terakhir ?? '') }}" required>
                @error('perawatan_terakhir')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-save">Simpan</button>
                <a href="{{ route('kendaraan.index') }}" class="btn btn-cancel">Kembali</a>
            </div>
        </form>
    </div>
@endsection
