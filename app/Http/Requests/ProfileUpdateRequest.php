<?php
namespace App\Http\Requests;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProfileUpdateRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name'          => ['required','string','max:255'],
            'username'      => ['required','string','max:50',Rule::unique(User::class)->ignore($this->user()->id)],
            'email'         => ['required','string','lowercase','email','max:255',Rule::unique(User::class)->ignore($this->user()->id)],
            'nim'           => ['nullable','string','max:20'],
            'prodi'         => ['nullable','string','max:100'],
            'kampus'        => ['nullable','string','max:150'],
            'angkatan'      => ['nullable','string','max:10'],
            'status'        => ['nullable','in:Aktif,Magang,Bekerja,Alumni'],
            'tempat_magang' => ['nullable','string','max:200'],
            'linkedin'      => ['nullable','url','max:255'],
            'github'        => ['nullable','url','max:255'],
            'instagram'     => ['nullable','string','max:100'],
            'bio'           => ['nullable','string','max:500'],
        ];
    }
}
