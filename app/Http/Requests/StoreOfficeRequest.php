<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreOfficeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'city_id' => 'required|exists:cities,id',
            'type' => 'nullable|string|max:100',
            'capacity' => 'required|integer|min:1',
            'price_per_hour' => 'required|numeric|min:0',
            'price_per_day' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:5120',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم المكتب مطلوب',
            'city_id.required' => 'يرجى اختيار المدينة',
            'city_id.exists' => 'المدينة المحددة غير موجودة',
            'capacity.required' => 'السعة مطلوبة',
            'capacity.min' => 'السعة يجب أن تكون على الأقل 1',
            'price_per_hour.required' => 'سعر الساعة مطلوب',
            'price_per_hour.numeric' => 'سعر الساعة يجب أن يكون رقماً',
        ];
    }
}