<?php

namespace App\Rak;

use Illuminate\Foundation\Http\FormRequest;

class RakRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, string>
     */
    public function rules(): array
    {
        $rules = [
            'lorong' => 'required',
            'kapasitas' => 'required|integer|min:1',
            'terisi' => 'required|integer|min:0|lte:kapasitas',
            'tipe' => 'required',
        ];

        if ($this->isMethod('post')) {
            $rules = ['kode' => 'required|max:10|unique:rak,kode'] + $rules;
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'kode.required' => 'Kode rak wajib diisi',
            'kode.unique' => 'Kode rak sudah ada',
            'lorong.required' => 'Lorong wajib dipilih',
            'kapasitas.required' => 'Kapasitas wajib diisi',
            'terisi.required' => 'Isi rak wajib diisi (boleh 0)',
            'terisi.lte' => 'Isi rak tidak boleh lebih dari kapasitas',
            'tipe.required' => 'Tipe rak wajib dipilih',
        ];
    }
}
