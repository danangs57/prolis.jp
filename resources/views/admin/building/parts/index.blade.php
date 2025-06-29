<div class="management_contents contents" style="display: none;"
    jsToggleName="edit" jsToggleValue="1">
    <x-managements.form.input name="name" label="物件名" required />
    <div class="flex-4">
        <x-managements.form.input name="postal_code" label="郵便番号" />
        <x-managements.form.select name="owner[prefecture_type_id]"
            value="{{ $building->prefecture_type_id ?? '' }}" selectType="enum"
            label="都道府県" :choices="\App\Enums\PrefTypeEnum::cases()" />
        <x-managements.form.input name="address1" label="住所1" />
        <x-managements.form.input name="address2" label="住所2" />
    </div>
    <div class="flex-4">
        <x-managements.form.input name="built_date" type="date"
            label="建築年" />
        <x-managements.form.input name="structure" label="構造" />
        <x-managements.form.input name="floor_count" label="階数" />
        <x-managements.form.input name="unit_count" label="戸数" />
    </div>
    <x-managements.form.input name="nearest_station" label="最寄駅" />

    <div class="google_map"
        data-address="{{ $building->address1 . $building->address2 }}"
        style="width: 100%; height: 400px; margin-top: 20px;">
    </div>
</div>
