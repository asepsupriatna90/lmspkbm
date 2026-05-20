<?php

namespace Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AcademicYearRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $academicYearId = $this->route('id');

        return [
            'nama' => [
                'required',
                'string',
                'max:20',
                'regex:/^\d{4}\/\d{4}$/',
                'unique:tahun_ajarans,nama,' . $academicYearId,
            ],
            'tanggal_mulai' => 'nullable|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'description' => 'nullable|string|max:1000',
            'status' => 'nullable|in:draft,active,completed,archived',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $nama = (string) $this->input('nama');

            if (!preg_match('/^(\d{4})\/(\d{4})$/', $nama, $matches)) {
                return;
            }

            if ((int) $matches[2] !== ((int) $matches[1] + 1)) {
                $validator->errors()->add('nama', 'Format tahun ajaran harus berurutan: YYYY/YYYY (contoh: 2025/2026).');
            }
        });
    }
}
