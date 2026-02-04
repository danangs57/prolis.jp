<?php

namespace App\Http\Requests\Managements\Admin;

use App\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function authorize()
    {
        return true; // 認可のロジックを追加することができます
    }

    public function rules()
    {
        $id = \Crypt::decrypt($this->route('admin')); // ルートからIDを取得
        $admin = Admin::find($id);
        return [
            'name' => 'required|string|max:255', // 名前のバリデーションルール
            'email' => 'required|email|unique:admins,email,' . $admin['email'] . ',email',
            'password' => 'nullable|string|min:8', // パスワードは任意
        ];
    }

    // エラーメッセージを追加
    public function messages()
    {
        return [
            'name.required' => '名前は必須です。',
            'name.string' => '名前は文字列でなければなりません。',
            'name.max' => '名前は255文字以内でなければなりません。',
            'email.required' => 'メールアドレスは必須です。',
            'email.email' => '有効なメールアドレスを入力してください。',
            'email.unique' => 'このメールアドレスはすでに使用されています。',
            'password.string' => 'パスワードは文字列でなければなりません。',
            'password.min' => 'パスワードは6文字以上でなければなりません。',
        ];
    }
}
