<x-managements.container>
    <x-managements.main sideName="{{ $building_room['name'] }}">
        <x-managements.edit-form :data="$building_room" route="admin.building_room"
            :head="['基本情報']">
            <div class="management_contents contents" jsToggleName="edit"
                jsToggleValue="0">
                <div class="flex-4">
                    <x-managements.form.input name="room_number" label="号室"
                        required />
                    <x-managements.form.input name="area" type="number"
                        label="㎡" />
                    <x-managements.form.input name="owner_name"
                        label="所有者名" />
                    <x-managements.form.input name="owner_postal_code"
                        label="所有者住所（郵便番号）" />
                </div>

                <div class="flex-4">
                    <x-managements.form.input name="owner_prefecture_type_id"
                        label="所有者住所（都道府県）" />
                    <x-managements.form.input name="owner_address1"
                        label="所有者住所（住所1）" />
                    <x-managements.form.input name="owner_address2"
                        label="所有者住所（住所2）" />
                </div>

                <div class="flex-4">
                    <x-managements.form.input name="owner_home_phone_number"
                        label="所有者自宅番号" />
                    <x-managements.form.input name="owner_mobile_phone_number"
                        label="所有者携帯番号" />
                    <x-managements.form.input name="owner_employer_name"
                        label="所有者勤務先名・所属先" />
                    <x-managements.form.input name="owner_employer_phone_number"
                        label="所有者勤務先番号" />
                </div>

                <div class="flex-4">
                    <x-managements.form.input name="co_owner_name"
                        label="共有名義者" />
                    <x-managements.form.input name="contract_price"
                        type="number" label="成約価格" />
                </div>
                <x-managements.form.input name="free_note" label="フリーメモ欄" />
            </div>
        </x-managements.edit-form>
    </x-managements.main>
</x-managements.container>
