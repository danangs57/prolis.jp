<div class="management_contents contents" jsToggleName="edit" jsToggleValue="0">
    <x-managements.form.input name="name" label="物件名" required />
    <x-managements.form.input name="address1" label="住所1" />
    <x-managements.form.input name="address2" label="住所2" />
    <x-managements.form.input name="postal_code" label="郵便番号" />
    <x-managements.form.input name="prefecture_type_id" label="都道府県" />
    <x-managements.form.input name="built_date" label="建築年" />
    <x-managements.form.input name="structure" label="構造" />
    <x-managements.form.input name="floor_count" label="階数" />
    <x-managements.form.input name="unit_count" label="戸数" />
    <x-managements.form.input name="nearest_station" label="最寄駅" />
    <div class="google_map"
        data-address="{{ $building->address1 . $building->address2 }}"
        style="width: 100%; height: 400px; margin-top: 20px;">
    </div>
</div>
