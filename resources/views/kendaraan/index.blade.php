@extends('layouts.app')

@section('title', 'Armada Operasional')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <h2 style="color: #ffffff;">Daftar Kendaraan</h2>
        @if (auth()->user()->hasRole('admin', 'staff'))
            <a class="btn btn-success" href="{{ route('kendaraan.create') }}">+ Tambah Kendaraan</a>
        @endif
    </div>

    @if (! auth()->user()->hasRole('admin', 'staff'))
        <div class="alert-info">
            Anda masuk sebagai <strong>{{ ucfirst(auth()->user()->role ?? 'guest') }}</strong> (mode lihat saja). Hanya Admin atau Staff yang dapat mengelola data kendaraan.
        </div>
    @endif

    <table class="vendor-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Jenis</th>
                <th>Nama</th>
                <th>Nomor Seri</th>
                <th>Kondisi</th>
                <th>Perawatan Terakhir</th>
                @if (auth()->user()->hasRole('admin', 'staff'))
                    <th>Aksi</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse ($data as $index => $kendaraan)
                @php
                    $kondisiClass = $kendaraan->kondisi === 'Baik'
                        ? 'status-tersedia'
                        : ($kendaraan->kondisi === 'Perlu Perbaikan' ? 'status-hampir' : 'status-penuh');
                @endphp
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $kendaraan->jenis_kendaraan }}</td>
                    <td>{{ $kendaraan->nama_kendaraan }}</td>
                    <td>{{ $kendaraan->nomor_seri }}</td>
                    <td><span class="status-badge {{ $kondisiClass }}">{{ $kendaraan->kondisi }}</span></td>
                    <td>{{ $kendaraan->perawatan_terakhir }}</td>
                    @if (auth()->user()->hasRole('admin', 'staff'))
                        <td style="white-space: nowrap;">
                            <a class="btn btn-primary btn-sm" href="{{ route('kendaraan.edit', $kendaraan->id) }}">Edit</a>
                            <form action="{{ route('kendaraan.destroy', $kendaraan->id) }}" method="POST" style="display: inline-block;"
                                  onsubmit="return confirm('Yakin ingin menghapus?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-cancel btn-sm">Hapus</button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->hasRole('admin', 'staff') ? 7 : 6 }}" style="text-align: center; padding: 24px; color: #94a3b8;">
                        Belum ada data kendaraan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
