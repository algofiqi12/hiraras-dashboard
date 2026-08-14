<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ProdukRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'kategori_id' => 'required|exists:kategori_produk,id',
            'nama_produk' => 'required|string|max:150',
            'harga'       => 'required|numeric|min:0',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,bmp,jfif|max:10240',
            'status'      => 'required|in:aktif,nonaktif',
        ];
    }

    public function messages(): array
    {
        return [
            'kategori_id.required' => 'Pilih kategori produk.',
            'kategori_id.exists'   => 'Kategori tidak valid.',
            'nama_produk.required' => 'Nama produk wajib diisi.',
            'nama_produk.max'      => 'Nama produk maksimal 150 karakter.',
            'harga.required'       => 'Harga produk wajib diisi.',
            'harga.numeric'        => 'Harga harus berupa angka.',
            'harga.min'            => 'Harga minimal Rp 0.',
            'stok.required'        => 'Stok produk wajib diisi.',
            'stok.integer'         => 'Stok harus berupa bilangan bulat.',
            'stok.min'             => 'Stok minimal 0.',
            'gambar.image'         => 'File harus berupa gambar valid.',
            'gambar.mimes'         => 'Format gambar harus jpeg, png, jpg, gif, webp, atau jfif.',
            'gambar.max'           => 'Ukuran gambar maksimal 10MB.',
            'status.required'      => 'Status produk wajib dipilih.',
            'status.in'            => 'Status tidak valid.',
        ];
    }
}
