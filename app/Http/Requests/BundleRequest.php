<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BundleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'bundle_price' => ['required', 'integer', 'between:1,4294967295'],
            'is_active' => ['required', 'boolean'],
            'products' => ['required', 'array', 'list', 'min:2'],
            'products.*' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->where('is_active', true)->where('is_available', true)],
        ];
    }

    public function messages(): array
    {
        return [
            'products.required' => 'Pilih minimal dua varian berbeda.',
            'products.min' => 'Pilih minimal dua varian berbeda.',
            'products.*.exists' => 'Salah satu varian sudah tidak tersedia. Periksa kembali pilihanmu.',
        ];
    }
}
