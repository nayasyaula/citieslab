<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class VideoRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|string|max:200',
            'description' => 'nullable|string',
            'url' => [ // Ubah dari 'video_url' menjadi 'url'
                'required',
                'url',
                function ($attribute, $value, $fail) {
                    // Validasi YouTube URL
                    if (!preg_match('/(youtube\.com|youtu\.be)/i', $value)) {
                        $fail('URL harus berupa link YouTube');
                        return;
                    }
                    
                    // Coba ekstrak video ID
                    preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $value, $matches);
                    
                    if (!isset($matches[1]) || strlen($matches[1]) !== 11) {
                        $fail('URL YouTube tidak valid');
                    }
                },
            ],
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'Judul video harus diisi',
            'title.max' => 'Judul video maksimal 200 karakter',
            'url.required' => 'URL video harus diisi', // Ubah pesan error
            'url.url' => 'URL video tidak valid',
        ];
    }

    // Optional: Normalize URL sebelum disimpan
    public function validated($key = null, $default = null)
    {
        $validated = parent::validated($key, $default);
        
        // Normalize YouTube URL
        if (isset($validated['url'])) {
            $url = $validated['url'];
            
            // Ekstrak video ID
            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $url, $matches);
            
            if (isset($matches[1])) {
                $videoId = $matches[1];
                // Simpan dalam format standar
                $validated['url'] = "https://www.youtube.com/watch?v=" . $videoId;
            }
        }
        
        return $validated;
    }
}