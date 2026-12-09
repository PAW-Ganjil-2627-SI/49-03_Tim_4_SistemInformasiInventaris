<?php

namespace App\Barang;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BarangController extends Controller
{
    public function index()
    {
        $barang = Barang::orderByDesc('kode_barang')->get();
        return view('barang.index', compact('barang'));
    }

    public function create()
    {
        return view('barang.form', ['barang' => new Barang()]);
    }

    public function store(Request $request)
    {
        Barang::create($this->validasi($request));
        return redirect()->route('barang.index')->with('sukses', 'Barang berhasil ditambahkan.');
    }

    public function edit(Barang $barang)
    {
        return view('barang.form', compact('barang'));
    }

    public function update(Request $request, Barang $barang)
    {
        $barang->update($this->validasi($request, $barang));
        return redirect()->route('barang.index')->with('sukses', 'Barang berhasil diperbarui.');
    }

    public function destroy(Barang $barang)
    {
        $barang->delete();
        return redirect()->route('barang.index')->with('sukses', 'Barang berhasil dihapus.');
    }

    private function validasi(Request $request, ?Barang $barang = null): array
    {
        return $request->validate([
            'kode_barang' => [
                'required', 'string', 'max:30', 'alpha_dash',
                Rule::unique('katalog_barang', 'kode_barang')->ignore($barang?->kode_barang, 'kode_barang'),
            ],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori'    => ['required', 'string', 'max:100'],
            'spesifikasi' => ['nullable', 'string', 'max:2000'],
            'satuan_unit' => ['required', 'string', 'max:30'],
        ], [
            'required'   => ':attribute wajib diisi.',
            'max'        => ':attribute maksimal :max karakter.',
            'alpha_dash' => ':attribute hanya boleh huruf, angka, - dan _ (tanpa spasi).',
            'unique'     => ':attribute sudah dipakai.',
        ]);
    }
}