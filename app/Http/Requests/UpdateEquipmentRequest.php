<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEquipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'code' => strtoupper(trim($this->code ?? '')),
        ]);
    }

    public function rules(): array
    {
        $equipment = $this->route('equipment');
        $equipmentId = $equipment?->id;

        return [
            'category_id' => 'required|exists:categories,id',
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('equipments', 'code')->ignore($equipmentId),
            ],
            'name' => 'required|string|max:100',
            'brand' => 'nullable|string|max:100',
            'condition' => 'required|in:baik,perlu servis,rusak',
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak ditemukan.',
            'code.required' => 'Kode peralatan wajib diisi.',
            'code.unique' => 'Kode peralatan sudah digunakan.',
            'name.required' => 'Nama peralatan wajib diisi.',
            'condition.required' => 'Kondisi wajib dipilih.',
            'condition.in' => 'Kondisi harus baik, perlu servis, atau rusak.',
        ];
    }
}
