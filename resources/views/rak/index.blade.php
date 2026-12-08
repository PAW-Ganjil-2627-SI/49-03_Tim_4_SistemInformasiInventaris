@extends('layouts.app')

@section('title', 'Zona & Rak Gudang')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px;">
        <div>
            <h2 style="color: #ffffff;">Daftar Lorong Rak</h2>
            <p style="color: #aaaaaa; font-size: 13px;">Lorong Utama A, B, dan C</p>
        </div>
        @if (auth()->user()->hasRole('admin', 'staff'))
            <a class="btn btn-success" href="{{ route('rak.create') }}">+ Tambah Rak</a>
        @endif
    </div>

    @if (! auth()->user()->hasRole('admin', 'staff'))
        <div class="alert-info">
            Anda masuk sebagai <strong>{{ ucfirst(auth()->user()->role ?? 'guest') }}</strong> (mode lihat saja). Hanya Admin atau Staff yang dapat mengelola rak.
        </div>
    @endif

    <table class="vendor-table">
        <thead>
            <tr>
                <th>Kode Rak</th>
                <th>Lorong</th>
                <th>Kapasitas</th>
                <th>Status</th>
                <th>Tipe Rak</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($raks as $rak)
                @php
                    if ($rak->terisi >= $rak->kapasitas) {
                        $status = 'Penuh';
                        $kelas = 'status-penuh';
                    } elseif ($rak->terisi >= 0.8 * $rak->kapasitas) {
                        $status = 'Hampir Penuh';
                        $kelas = 'status-hampir';
                    } else {
                        $status = 'Tersedia';
                        $kelas = 'status-tersedia';
                    }
                @endphp
                <tr>
                    <td>{{ $rak->kode }}</td>
                    <td>{{ $rak->lorong }}</td>
                    <td>{{ $rak->terisi }} / {{ $rak->kapasitas }} kg</td>
                    <td><span class="status-badge {{ $kelas }}">{{ $status }}</span></td>
                    <td>{{ $rak->tipe }}</td>
                    <td style="white-space: nowrap;">
                        @if (auth()->user()->hasRole('admin', 'staff'))
                            <a class="btn btn-primary btn-sm" href="{{ route('rak.edit', $rak->kode) }}">Edit</a>
                        @endif

                        @if (auth()->user()->hasRole('admin'))
                            <form action="{{ route('rak.destroy', $rak->kode) }}" method="POST" style="display:inline-block;"
                                  onsubmit="return confirm('Yakin mau hapus rak ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-cancel btn-sm">Hapus</button>
                            </form>
                        @endif

                        @if (auth()->user()->hasRole('viewer'))
                            <span style="color: #94a3b8; font-size: 13px;">Hanya lihat</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center; padding: 24px; color: #94a3b8;">
                        Belum ada data rak di database.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
