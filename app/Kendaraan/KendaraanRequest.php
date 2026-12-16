<?php

namespace App\Kendaraan;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KendaraanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, array<int, mixed>|string>
     */
    public function rules(): array
    {
        $kendaraan = $this->route('kendaraan');
        $id = $kendaraan instanceof Kendaraan ? $kendaraan->id : $kendaraan;

        return [
            'jenis_kendaraan' => 'required',
            'nama_kendaraan' => 'required',
            'nomor_seri' => [
                'required',
                Rule::unique('kendaraan', 'nomor_seri')->ignore($id),
            ],
            'kondisi' => 'required',
            'perawatan_terakhir' => 'required|date',
        ];
    }
}
