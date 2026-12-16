<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return (bool) $this->user()?->is_admin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'integer', 'min:1', 'max:2147483647'],
            'stock' => ['required', 'integer', 'min:0', 'max:2147483647'],
            'image' => [$this->isMethod('POST') ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'aroma_family' => ['nullable', 'string', Rule::in(array_keys(config('toko.aroma.keluarga')))],
            'aroma_notes' => ['nullable', 'string', 'max:500'],
            'aroma_intensity' => ['nullable', 'integer', Rule::in(array_keys(config('toko.aroma.intensitas')))],
            'burn_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'price.min' => 'Harga minimal Rp 1.',
            'stock.min' => 'Stok tidak boleh negatif.',
            'image.image' => 'Gambar harus berupa file gambar.',
            'image.mimes' => 'Gunakan gambar JPG, PNG, atau WebP.',
            'image.max' => 'Ukuran gambar maksimal 2 MB.',
        ];
    }
}
