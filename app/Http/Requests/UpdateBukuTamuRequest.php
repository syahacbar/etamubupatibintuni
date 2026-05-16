<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBukuTamuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->isPetugas() || auth()->user()->isAdmin());
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array|string>
     */
    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'nik' => ['required', 'numeric', 'digits:16', Rule::unique('buku_tamus')->ignore($this->route('bukuTamu'))],
            'instansi' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'no_hp' => 'required|regex:/^(\+62|0)[0-9]{9,12}$/',
            'email' => 'required|email|max:255',
            'alamat' => 'required|string|max:500',
            'tujuan_kunjungan' => 'required|string|max:500',
            'bertemu_dengan' => 'required|string|max:255',
            'keperluan' => 'required|string|max:500',
            'prioritas' => 'required|in:biasa,penting,sangat penting',
            'tanggal_kunjungan' => 'required|date|date_format:Y-m-d',
            'jam_kunjungan' => 'required|date_format:H:i',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:5120',
            'catatan' => 'nullable|string|max:500',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap harus diisi.',
            'nik.required' => 'NIK harus diisi.',
            'nik.numeric' => 'NIK harus berupa angka.',
            'nik.digits' => 'NIK harus 16 digit.',
            'nik.unique' => 'NIK sudah terdaftar dalam sistem.',
            'no_hp.required' => 'Nomor HP harus diisi.',
            'no_hp.regex' => 'Format nomor HP tidak valid.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Format email tidak valid.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan harus diisi.',
            'tanggal_kunjungan.date_format' => 'Format tanggal harus YYYY-MM-DD.',
            'jam_kunjungan.required' => 'Jam kunjungan harus diisi.',
            'jam_kunjungan.date_format' => 'Format jam harus HH:MM.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.max' => 'Ukuran foto maksimal 5MB.',
        ];
    }
}
