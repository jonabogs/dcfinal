<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $employeeId = $this->route('employee')?->id;

        return [
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'email'      => 'required|email|unique:employees,email,' . $employeeId,
            'phone'      => 'nullable|string|max:20',
            'department' => 'nullable|string|max:100',
            'position'   => 'nullable|string|max:100',
            'status'     => 'required|in:active,inactive',
        ];
    }
}
