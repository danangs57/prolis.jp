<?php

namespace App\Http\Requests\Admin;

use App\Enums\RoleTypeEnum;
use App\Models\Admin;
use Illuminate\Foundation\Http\FormRequest;

class UpsertRequest extends FormRequest
{
    public function authorize()
    {
        return true; // 認可のロジックを追加することができます
    }

    public function rules()
    {
        $admin = $this->route('admin');
        if ($admin) {
            $id = \Crypt::decrypt($admin);
            $admin = Admin::find($id);
        }
        /** @var \App\Models\Admin|null $me */
        $me = \Auth::guard('admin')->user();
        $isMaster = $me?->isManager() ?? false;
        $isCreating = !$admin;
        $canCreateGeneral = $me?->canCreateGeneralStaff() ?? false;
        $isGeneral = $me?->isGeneral() ?? false;
        $isSubManager = $me?->isSubManager() ?? false;
        $isLeader = $me?->isLeader() ?? false;
        $isSelfEditing = $admin && $me && $admin->id === $me->id;
        $isTargetGeneral = $admin?->isGeneral() ?? false;
        if ($isMaster) {
            return [
                'name' => 'required|string|max:255', // 名前のバリデーションルール
                'role_type_id' => 'required|integer',
                'employee_number' => 'required|string|max:255',
                'password' => 'nullable|string|min:8', // パスワードは任意
                'is_enabled' => 'required|boolean',
                'icon_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3072',
            ];
        }
        if (($isSubManager || $isLeader) && !$isCreating && $isSelfEditing) {
            return [
                'name' => 'required|string|max:255',
                'employee_number' => 'required|string|max:255',
                'password' => 'nullable|string|min:8',
                'role_type_id' => 'sometimes|in:' . (string) $admin->role_type_id,
                'is_enabled' => 'required|boolean',
                'joined_at' => 'nullable|date',
                'birth_date' => 'nullable|date',
                'employment_type_id' => 'nullable|integer',
                'position_type_id' => 'nullable|integer',
                'icon_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3072',
            ];
        }
        if ($isSubManager && !$isCreating && $isTargetGeneral) {
            return [
                'name' => 'required|string|max:255',
                'employee_number' => 'required|string|max:255',
                'password' => 'nullable|string|min:8',
                'role_type_id' => 'sometimes|in:' . RoleTypeEnum::GENERAL->value,
                'is_enabled' => 'required|boolean',
                'joined_at' => 'nullable|date',
                'birth_date' => 'nullable|date',
                'employment_type_id' => 'nullable|integer',
                'position_type_id' => 'nullable|integer',
                'icon_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3072',
            ];
        }
        if ($isGeneral && !$isCreating && $isSelfEditing) {
            return [
                'name' => 'required|string|max:255',
                'employee_number' => 'required|string|max:255',
                'password' => 'nullable|string|min:8',
                'role_type_id' => 'sometimes|in:' . (string) $admin->role_type_id,
                'is_enabled' => 'required|boolean',
                'joined_at' => 'nullable|date',
                'birth_date' => 'nullable|date',
                'employment_type_id' => 'nullable|integer',
                'position_type_id' => 'nullable|integer',
                'icon_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3072',
            ];
        }
        if ($canCreateGeneral && $isCreating) {
            return [
                'name' => 'required|string|max:255',
                'employee_number' => 'required|string|max:255',
                'password' => 'required|string|min:8',
                'role_type_id' => 'required|in:' . RoleTypeEnum::GENERAL->value,
                'is_enabled' => 'required|in:1',
                'joined_at' => 'nullable|date',
                'birth_date' => 'nullable|date',
                'employment_type_id' => 'nullable|integer',
                'position_type_id' => 'nullable|integer',
                'icon_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3072',
            ];
        }
        return [
            'password' => 'nullable|string|min:8', // パスワードは任意
            'icon_file' => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:3072',
        ];
    }

    // エラーメッセージを追加
    public function messages()
    {
        return [
            'name.required' => 'スタッフ名は必須です。',
            'name.string' => 'スタッフ名は文字列でなければなりません。',
            'name.max' => 'スタッフ名は255文字以内でなければなりません。',
            'role_type_id.required' => '権限は必須です。',
            'role_type_id.integer' => '権限は整数でなければなりません。',
            'role_type_id.exists' => '権限は存在しません。',
            'employee_number.required' => '社員Noは必須です。',
            'is_enabled.required' => '利用状態を選択してください。',
            'is_enabled.boolean' => '利用状態の値が不正です。',
        ];
    }
}
