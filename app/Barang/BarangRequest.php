<?php

namespace App\Barang;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BarangRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $barang = $this->route('barang');
        $kodeBarang = $barang instanceof Barang ? $barang->kode_barang : $barang;

        return [
            'kode_barang' => [
                'required',
                'string',
                'max:30',
                'alpha_dash',
                Rule::unique('katalog_barang', 'kode_barang')->ignore($kodeBarang, 'kode_barang'),
            ],
            'nama_barang' => ['required', 'string', 'max:150'],
            'kategori' => ['required', 'string', 'max:100'],
            'spesifikasi' => ['nullable', 'string', 'max:2000'],
            'satuan_unit' => ['required', 'string', 'max:30'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ':attribute maksimal :max karakter.',
            'alpha_dash' => ':attribute hanya boleh huruf, angka, - dan _ (tanpa spasi).',
            'unique' => ':attribute sudah dipakai.',
        ];
    }
}
