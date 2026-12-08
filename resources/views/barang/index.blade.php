@extends('layouts.app')

@section('title', 'Daftar Katalog Barang')
@section('subtitle', 'Modul Katalog Barang')

@section('content')
    @if (session('sukses'))
        <div class="sukses-box">{{ session('sukses') }}</div>
    @endif

    <a href="{{ route('barang.create') }}" class="btn-tambah">+ Tambah Barang Baru</a>

    <h3>Tabel Daftar Katalog Barang</h3>
    <table>
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Spesifikasi Teknis</th>
                <th>Satuan</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($barang as $item)
                <tr>
                    <td>{{ $item->kode_barang }}</td>
                    <td>{{ $item->nama_barang }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td>{{ $item->spesifikasi }}</td>
                    <td>{{ $item->satuan_unit }}</td>
                    <td>
                        <a href="{{ route('barang.edit', $item) }}" class="btn-edit">Edit</a>
                        <span class="separator">|</span>
                        <form action="{{ route('barang.destroy', $item) }}" method="POST" class="inline"
                              onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-hapus">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center; padding:24px; color:#94a3b8;">Belum ada data barang di database.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <form action="{{ route('logout') }}" method="POST" class="actions">
        @csrf
        <button type="submit" class="btn-hapus">Logout</button>
    </form>
@endsection