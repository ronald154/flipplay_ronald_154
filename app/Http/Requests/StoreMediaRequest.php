<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreMediaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isPatch = $this->isMethod('PATCH');
        $presence = $isPatch ? 'sometimes' : 'required';

        // Saat PATCH, judul milik media itu sendiri dikecualikan dari cek duplikat.
        $media = $this->route('media');
        $mediaId = $media instanceof \App\Models\Media ? $media->id : $media;

        return [
            'title'       => [$presence, 'string', 'max:255', Rule::unique('media', 'title')->ignore($mediaId)],
            'type'        => [$presence, Rule::in(['anime', 'manga', 'drama', 'light_novel'])],
            'genre'       => [$presence, 'string', 'max:100'],
            'total_parts' => ['sometimes', 'nullable', 'integer', 'min:0'],
            'status'      => ['sometimes', Rule::in(['ongoing', 'completed', 'upcoming'])],
            'description' => ['sometimes', 'nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul media wajib diisi',
            'title.unique'   => 'Judul media sudah terdaftar',
            'type.required'  => 'Jenis media wajib diisi',
            'type.in'        => 'Jenis media harus salah satu dari: anime, manga, drama, light_novel',
            'genre.required' => 'Genre wajib diisi',
            'total_parts.min' => 'Jumlah episode/chapter tidak boleh kurang dari 0',
            'status.in'      => 'Status harus salah satu dari: ongoing, completed, upcoming',
        ];
    }
}
