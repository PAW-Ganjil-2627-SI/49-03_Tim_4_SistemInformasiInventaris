<?php

namespace App\Vendor;

use Illuminate\Foundation\Http\FormRequest;

class VendorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => 'required|string|max:50',
            'name' => 'required|string|max:150',
            'office_address' => 'required|string',
            'email' => 'required|email|max:100',
            'phone' => 'required|string|max:30',
            'tax_id' => 'required|string|max:50',
            'business_license_number' => 'required|string|max:50',
            'status' => 'required|in:active,inactive,suspend',
            'pic_name' => 'required|string|max:100',
            'pic_position' => 'required|string|max:100',
            'pic_email' => 'required|email|max:100',
            'pic_phone' => 'required|string|max:30',
        ];
    }
}
