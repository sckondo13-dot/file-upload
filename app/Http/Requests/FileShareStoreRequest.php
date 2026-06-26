<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class FileShareStoreRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title' => ['required', 'max:255'],

            'expire_days' => [
                'required',
                'in:5,7',
            ],

            'password' => ['nullable', 'max:255'],

            'files' => ['required', 'array'],

            'files.*' => [
                'file',
                'max:102400',
            ],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => 'タイトル',
            'expire_days' => '保存期間',
            'password' => 'パスワード',
            'files' => 'ファイル',
        ];
    }
    public function messages(): array
    {
        return [
            'required' => ':attributeを入力してください。',
            'files.required' => 'ファイルを選択してください。',
            'expire_days.in' => '保存期間が不正です。',
        ];
    }
}
