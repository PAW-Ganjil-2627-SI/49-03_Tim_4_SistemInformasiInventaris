@extends('layouts.app')

@section('title', 'Daftar Katalog Barang')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h2 style="color: #ffffff;">Daftar Katalog Barang</h2>
        @if (auth()->user()->hasRole('admin', 'staff'))
            <a href="{{ route('barang.create') }}" class="btn btn-success">+ Tambah Barang Baru</a>
        @endif
    </div>

    @if (! auth()->user()->hasRole('admin', 'staff'))
        <div class="alert-info">
            Anda masuk sebagai <strong>{{ ucfirst(auth()->user()->role ?? 'guest') }}</strong> (mode lihat saja). Hanya Admin atau Staff yang dapat menambah, mengubah, atau menghapus data barang.
        </div>
    @endif

    <table class="vendor-table">
        <thead>
            <tr>
                <th>Kode Barang</th>
                <th>Nama Barang</th>
                <th>Kategori</th>
                <th>Spesifikasi Teknis</th>
                <th>Satuan</th>
                @if (auth()->user()->hasRole('admin', 'staff'))
                    <th>Aksi</th>
                @endif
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
                    @if (auth()->user()->hasRole('admin', 'staff'))
                        <td style="white-space: nowrap;">
                            <a href="{{ route('barang.edit', $item) }}" class="btn btn-primary btn-sm">Edit</a>
                            <form action="{{ route('barang.destroy', $item) }}" method="POST" style="display: inline-block;"
                                  onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-cancel btn-sm">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->hasRole('admin', 'staff') ? 6 : 5 }}" style="text-align:center; padding:24px; color:#94a3b8;">
                        Belum ada data barang di database.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
