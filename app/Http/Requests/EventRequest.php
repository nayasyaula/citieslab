<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => 'required|string|max:200',
            'subtitle' => 'nullable|string|max:100',
            'description' => 'required|string',
            'register_url' => 'nullable|url',
            'status' => 'required|in:draft,published,archived',
            'publish_date' => 'required|date',
        ];

        if ($this->isMethod('post')) {
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
        } else {
            $rules['image'] = 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul event harus diisi',
            'title.max' => 'Judul event maksimal 200 karakter',
            'subtitle.max' => 'Subtitle maksimal 100 karakter',
            'description.required' => 'Deskripsi event harus diisi',
            'register_url.url' => 'URL registrasi harus valid',
            'status.required' => 'Status harus dipilih',
            'publish_date.required' => 'Tanggal publikasi harus diisi',
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp',
            'image.max' => 'Ukuran gambar maksimal 5MB',
        ];
    }
}