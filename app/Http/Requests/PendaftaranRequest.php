<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PendaftaranRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'peserta'             => ['required', 'array', 'min:1'],
            'peserta.*.nama'      => ['required', 'string', 'max:100'],
            'peserta.*.email'     => ['required', 'email', 'unique:pesertas,email'],
            'peserta.*.divisi'    => ['required', 'in:frontend,backend,fullstack,mobile'],
            'peserta.*.no_hp'     => ['required', 'string', 'max:20'],
        ];
    }

    public function messages(): array
    {
        return [
            'peserta.*.nama.required'  => 'Nama peserta ke-:index wajib diisi.',
            'peserta.*.email.email'    => 'Format email peserta ke-:index tidak valid.',
            'peserta.*.email.unique'   => 'Email peserta ke-:index sudah terdaftar.',
            'peserta.*.divisi.in'      => 'Divisi peserta ke-:index tidak valid.',
        ];
    }
}