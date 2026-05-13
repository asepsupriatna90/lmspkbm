<?php

namespace Modules\Academic\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SemesterRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $semesterId = $this->route('semester') ? $this->route('semester')->id : null;

        return [
            'nama' => [
                'required',
                'string',
                'max:255',
                'unique:semesters,nama,' . $semesterId . ',id,tahun_ajaran_id,' . $this->tahun_ajaran_id,
            ],
            'tahun_ajaran_id' => 'required|exists:tahun_ajarans,id',
            'tanggal_mulai' => 'required|date|before:tanggal_selesai',
            'tanggal_selesai' => 'required|date|after:tanggal_mulai',
            'status' => 'sometimes|in:draft,active,completed,archived',
            'order' => 'sometimes|integer|min:1',
            'description' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            'nama' => 'Nama Semester',
            'tahun_ajaran_id' => 'Tahun Ajaran',
            'tanggal_mulai' => 'Tanggal Mulai',
            'tanggal_selesai' => 'Tanggal Selesai',
            'order' => 'Urutan',
            'description' => 'Deskripsi',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array
     */
    public function messages()
    {
        return [
            'nama.unique' => 'Nama semester sudah ada dalam tahun ajaran yang dipilih.',
            'tanggal_mulai.before' => 'Tanggal mulai harus sebelum tanggal selesai.',
            'tanggal_selesai.after' => 'Tanggal selesai harus setelah tanggal mulai.',
        ];
    }
}