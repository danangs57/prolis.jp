<div class="management_contents contents" jsToggleName="edit" jsToggleValue="0">
    @php
        $statusOptions = [
            1 => '有効',
            0 => '無効',
        ];
        $defaultStatus = old('is_enabled');
        if ($defaultStatus === null) {
            $defaultStatus = isset($admin) ? (int) $admin->is_enabled : 1;
        }
        $me = \Auth::guard('admin')->user();
        $isMaster = $me?->isManager() ?? false;
        $isSubManager = $me?->isSubManager() ?? false;
        $isGeneral = $me?->isGeneral() ?? false;
        $isLeader = $me?->isLeader() ?? false;
        $isCreating = !isset($admin);
        $isSelfEditing = isset($admin) && $me && $admin->id === $me->id;
        $isTargetGeneral = isset($admin) ? $admin->isGeneral() : true;
        $masterCount = \App\Models\Admin::where(
            'role_type_id',
            \App\Enums\RoleTypeEnum::MANAGER->value,
        )->count();
        $isSingleMasterEditing =
            isset($admin) &&
            $admin->isManager() &&
            $masterCount <= 1 &&
            $isSelfEditing;
    @endphp
    @if ($isMaster)
        <div class="flex-4">

            <x-managements.form.select name="role_type_id" label="権限"
                isNullOptionAdd=0 selectType="enum" :choices="\App\Enums\RoleTypeEnum::cases()" required
                :disabled="$isSingleMasterEditing" />
            <x-managements.form.select name="is_enabled" label="利用状態"
                selectType="array" isNullOptionAdd=0 :choices="$statusOptions"
                :value="$defaultStatus" required :disabled="$isSingleMasterEditing" />
            @if ($isSingleMasterEditing)
                <input name="role_type_id" type="hidden"
                    value="{{ old('role_type_id', $admin->role_type_id ?? $me?->role_type_id) }}">
                <input name="is_enabled" type="hidden"
                    value="{{ old('is_enabled', $admin->is_enabled ?? $defaultStatus) }}">
            @endif
        </div>
        <div class="second-container" style="margin-top: 20px;">
            <div class="title">スタッフ情報</div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="employee_number" label="社員No"
                    required />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                @if ($admin ?? false)
                    <x-managements.form.input name="password" type="password"
                        value="" label="パスワード" />
                @else
                    <x-managements.form.input name="password" type="password"
                        value="" label="パスワード" required />
                @endif
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="name" label="スタッフ名"
                    required />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="birth_date" type="date"
                    label="生年月日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="joined_at" type="date"
                    label="入社日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="employment_type_id"
                    isNullOptionAdd=0 label="雇用形態" selectType="enum"
                    :choices="\App\Enums\AdminEmploymentTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="position_type_id"
                    label="役職" selectType="enum" :choices="\App\Enums\AdminPositionTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.file name="icon_path" label="アイコン画像"
                    :isImgView="true" :maxSize="2" accept="image/*" />
            </div>
        </div>
    @elseif ($isSubManager && !$isCreating && $isTargetGeneral)
        <div class="flex-4">
            <x-managements.form.select name="role_type_id" label="権限"
                disabled isNullOptionAdd=0 selectType="enum"
                :choices="\App\Enums\RoleTypeEnum::cases()" />
            <input name="role_type_id" type="hidden"
                value="{{ old('role_type_id', $admin->role_type_id ?? $me?->role_type_id) }}">
            <x-managements.form.select name="is_enabled" label="利用状態"
                selectType="array" isNullOptionAdd=0 :choices="$statusOptions"
                :value="$defaultStatus" required />
        </div>
        <div class="second-container" style="margin-top: 20px;">
            <div class="title">スタッフ情報</div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="employee_number" label="社員No"
                    required />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="password" type="password"
                    value="" label="パスワード" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="name" label="スタッフ名"
                    required />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="birth_date" type="date"
                    label="生年月日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="joined_at" type="date"
                    label="入社日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="employment_type_id"
                    isNullOptionAdd=0 label="雇用形態" selectType="enum"
                    :choices="\App\Enums\AdminEmploymentTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="position_type_id"
                    label="役職" selectType="enum" :choices="\App\Enums\AdminPositionTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.file name="icon_path" label="アイコン画像"
                    :isImgView="true" :maxSize="2" accept="image/*" />
            </div>
        </div>
    @elseif (($isSubManager || $isLeader) && !$isCreating && $isSelfEditing)
        <div class="flex-4">
            <x-managements.form.select name="role_type_id" label="権限"
                disabled isNullOptionAdd=0 selectType="enum"
                :choices="\App\Enums\RoleTypeEnum::cases()" />
            <input name="role_type_id" type="hidden"
                value="{{ old('role_type_id', $admin->role_type_id ?? $me?->role_type_id) }}">
            <x-managements.form.select name="is_enabled" label="利用状態"
                disabled selectType="array" isNullOptionAdd=0
                :choices="$statusOptions" :value="$defaultStatus" required />
            <input name="is_enabled" type="hidden"
                value="{{ old('is_enabled', $admin->is_enabled ?? $defaultStatus) }}">
        </div>
        <div class="second-container" style="margin-top: 20px;">
            <div class="title">スタッフ情報</div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="employee_number"
                    label="社員No" required disabled />
                <input name="employee_number" type="hidden"
                    value="{{ old('employee_number', $admin->employee_number ?? '') }}">
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                @if ($admin ?? false)
                    <x-managements.form.input name="password" type="password"
                        value="" label="パスワード" />
                @else
                    <x-managements.form.input name="password" type="password"
                        value="" label="パスワード" required />
                @endif
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="name" label="スタッフ名"
                    required disabled />
                <input name="name" type="hidden"
                    value="{{ old('name', $admin->name ?? '') }}">
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="birth_date" type="date"
                    label="生年月日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="joined_at" type="date"
                    label="入社日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="employment_type_id"
                    isNullOptionAdd=0 label="雇用形態" selectType="enum"
                    :choices="\App\Enums\AdminEmploymentTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="position_type_id"
                    label="役職" selectType="enum" :choices="\App\Enums\AdminPositionTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.file name="icon_path" label="アイコン画像"
                    :isImgView="true" :maxSize="2" accept="image/*" />
            </div>
        </div>
    @elseif ($isSubManager && $isCreating)
        <div class="flex-4">
            <x-managements.form.select name="role_type_id" label="権限"
                isNullOptionAdd=0 selectType="array" :choices="[
                    \App\Enums\RoleTypeEnum::GENERAL
                        ->value => \App\Enums\RoleTypeEnum::GENERAL->label(),
                ]"
                :value="\App\Enums\RoleTypeEnum::GENERAL->value" readonly required />
            <x-managements.form.select name="is_enabled" label="利用状態"
                selectType="array" isNullOptionAdd=0 :choices="[1 => '有効']"
                :value="1" readonly required />
        </div>
        <div class="second-container" style="margin-top: 20px;">
            <div class="title">スタッフ情報</div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="employee_number"
                    label="社員No" required />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="password" type="password"
                    value="" label="パスワード" required />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="name" label="スタッフ名"
                    required />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="birth_date" type="date"
                    label="生年月日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="joined_at" type="date"
                    label="入社日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="employment_type_id"
                    isNullOptionAdd=0 label="雇用形態" selectType="enum"
                    :choices="\App\Enums\AdminEmploymentTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="position_type_id"
                    label="役職" selectType="enum" :choices="\App\Enums\AdminPositionTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.file name="icon_path" label="アイコン画像"
                    :isImgView="true" :maxSize="2" accept="image/*" />
            </div>
        </div>
    @elseif ($isGeneral && !$isCreating && $isSelfEditing)
        <div class="flex-4">
            <x-managements.form.select name="role_type_id" label="権限"
                disabled isNullOptionAdd=0 selectType="enum"
                :choices="\App\Enums\RoleTypeEnum::cases()" />
            <input name="role_type_id" type="hidden"
                value="{{ old('role_type_id', $admin->role_type_id ?? $me?->role_type_id) }}">
            <x-managements.form.select name="is_enabled" label="利用状態"
                disabled selectType="array" isNullOptionAdd=0
                :choices="$statusOptions" :value="$defaultStatus" required />
            <input name="is_enabled" type="hidden"
                value="{{ old('is_enabled', $admin->is_enabled ?? $defaultStatus) }}">
        </div>
        <div class="second-container" style="margin-top: 20px;">
            <div class="title">スタッフ情報</div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="employee_number"
                    label="社員No" required disabled />
                <input name="employee_number" type="hidden"
                    value="{{ old('employee_number', $admin->employee_number ?? '') }}">
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                @if ($admin ?? false)
                    <x-managements.form.input name="password" type="password"
                        value="" label="パスワード" />
                @else
                    <x-managements.form.input name="password" type="password"
                        value="" label="パスワード" required />
                @endif
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="name" label="スタッフ名"
                    required disabled />
                <input name="name" type="hidden"
                    value="{{ old('name', $admin->name ?? '') }}">
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="birth_date" type="date"
                    label="生年月日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="joined_at" type="date"
                    label="入社日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="employment_type_id"
                    isNullOptionAdd=0 label="雇用形態" selectType="enum"
                    :choices="\App\Enums\AdminEmploymentTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="position_type_id"
                    label="役職" selectType="enum" :choices="\App\Enums\AdminPositionTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.file name="icon_path" label="アイコン画像"
                    :isImgView="true" :maxSize="2" accept="image/*" />
            </div>
        </div>
    @else
        <div class="flex-4">
            <x-managements.form.select name="role_type_id" label="権限"
                disabled isNullOptionAdd=0 selectType="enum"
                :choices="\App\Enums\RoleTypeEnum::cases()" />
            <x-managements.form.select name="is_enabled" label="利用状態"
                disabled selectType="array" isNullOptionAdd=0
                :choices="$statusOptions" :value="$defaultStatus" />
        </div>
        <div class="second-container" style="margin-top: 20px;">
            <div class="title">スタッフ情報</div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="employee_number"
                    label="社員No" disabled />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                @if ($admin ?? false)
                    <x-managements.form.input name="password" type="password"
                        value="" label="パスワード" />
                @else
                    <x-managements.form.input name="password" type="password"
                        value="" label="パスワード" required />
                @endif
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="name" label="スタッフ名"
                    disabled />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="birth_date" type="date"
                    disabled label="生年月日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.input name="joined_at" type="date"
                    disabled label="入社日" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="employment_type_id" disabled
                    label="雇用形態" selectType="enum" :choices="\App\Enums\AdminEmploymentTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.select name="position_type_id" disabled
                    label="役職" selectType="enum" :choices="\App\Enums\AdminPositionTypeEnum::cases()" />
            </div>
            <div class="flex-4" style="margin-bottom: 10px;">
                <x-managements.form.file name="icon_path" label="アイコン画像"
                    :isImgView="true" :maxSize="2" accept="image/*" />
            </div>
        </div>

    @endif
</div>
