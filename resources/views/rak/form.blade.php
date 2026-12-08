@php
    $edit = $rak !== null;
@endphp

@extends('layouts.app')

@section('title', ($edit ? 'Edit' : 'Tambah') . ' Lorong dan Rak')

@section('content')
    <div class="form-container">
        <h2>{{ $edit ? 'Edit Rak ' . $rak->kode : 'Tambah Rak Baru' }}</h2>

        <form action="{{ $edit ? route('rak.update', $rak->kode) : route('rak.store') }}" method="POST">
            @csrf
            @if ($edit)
                @method('PUT')
            @endif

            <div class="form-group">
                <label for="kode">Kode Rak</label>
                <input type="text" id="kode" name="kode" class="form-control" placeholder="cth: A104"
                       value="{{ old('kode', $rak->kode ?? '') }}" {{ $edit ? 'readonly' : 'required' }}>
                @error('kode')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="lorong">Lorong</label>
                <select id="lorong" name="lorong" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    @foreach (['Lorong A', 'Lorong B', 'Lorong C'] as $l)
                        <option value="{{ $l }}" {{ old('lorong', $rak->lorong ?? '') == $l ? 'selected' : '' }}>{{ $l }}</option>
                    @endforeach
                </select>
                @error('lorong')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="kapasitas">Kapasitas (Kg)</label>
                <input type="number" id="kapasitas" name="kapasitas" class="form-control" placeholder="1000" min="1"
                       value="{{ old('kapasitas', $rak->kapasitas ?? '') }}" required>
                @error('kapasitas')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="terisi">Terisi Saat Ini (Kg)</label>
                <input type="number" id="terisi" name="terisi" class="form-control" placeholder="0" min="0"
                       value="{{ old('terisi', $rak->terisi ?? '') }}" required>
                @error('terisi')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="tipe">Tipe Rak</label>
                <select id="tipe" name="tipe" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    @foreach (['Pallet Rack', 'Shelving', 'Cold Storage'] as $t)
                        <option value="{{ $t }}" {{ old('tipe', $rak->tipe ?? '') == $t ? 'selected' : '' }}>{{ $t }}</option>
                    @endforeach
                </select>
                @error('tipe')
                    <div class="field-error">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
                <button type="submit" class="btn btn-save">Simpan</button>
                <a href="{{ route('rak.index') }}" class="btn btn-cancel">Batal</a>
            </div>
        </form>
    </div>
@endsection
