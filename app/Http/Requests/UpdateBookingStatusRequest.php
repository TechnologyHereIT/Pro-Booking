<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBookingStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->isAdmin();
    }

    public function rules(): array
    {
        return [
            'status' => 'required|in:confirmed,completed,cancelled',
        ];
    }

    public function messages(): array
    {
        return [
            'status.required' => 'يرجى تحديد الحالة الجديدة',
            'status.in' => 'الحالة المحددة غير صحيحة',
        ];
    }
}