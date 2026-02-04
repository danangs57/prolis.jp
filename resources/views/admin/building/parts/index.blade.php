@php
    $authAdmin = \Illuminate\Support\Facades\Auth::guard('admin')->user();
    $canUploadBrochure = $authAdmin?->canUploadBrochure() ?? false;
    $currentBrochurePath = old(
        'brochure_file_path',
        $building->brochure_file_path ?? '',
    );
@endphp
<div class="management_contents contents" style="display: none;"
    jsToggleName="edit" jsToggleValue="1">
    <div class="flex-2">
        <x-managements.form.input name="name" label="物件名" required
            width="50" />
        @if ($canUploadBrochure)
            <div class="input-form-parent" style="flex: 1;">
                <div class="input-form">
                    <p class="label">
                        @if ($building->brochure_file_path ?? false)
                            <a class="dummy-link"
                                href="{{ $building->brochure_file_path }}"
                                target="_blank">
                                分譲時パンフ(DL)
                            </a>
                        @else
                            分譲時パンフ
                        @endif
                    </p>
                    <p class="form">
                        <input name="brochure_file_path_file" type="file">
                        <input name="brochure_file_path" type="hidden"
                            value="{{ $currentBrochurePath }}">
                    </p>
                </div>
            </div>
        @endif
    </div>
    <div class="flex-4">
        <x-managements.form.input name="postal_code" label="郵便番号" />
        <x-managements.form.select name="prefecture_type_id"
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
    <div class="flex-2">
        <x-managements.form.input name="nearest_station" label="最寄駅"
            width="50" />
        <div class="flex-2">
            <x-managements.form.input name="case_suggested_price" type="number"
                label="事例提示価格{{ $building->case_suggested_price ? '（' . number_format($building->case_suggested_price) . '円）' : '' }}" />
            <x-managements.form.input name="reference_price" type="number"
                label="参考価格{{ $building->reference_price ? '（' . number_format($building->reference_price) . '円）' : '' }}" />
        </div>
    </div>
    <div class="flex-4">

        <x-managements.form.input name="contract_price" type="number"
            label="成約価格{{ $building->contract_price ? '（' . number_format($building->contract_price) . '円）' : '' }}" />
        <x-managements.form.input name="rent_market_price" type="number"
            label="家賃相場{{ $building->rent_market_price ? '（' . number_format($building->rent_market_price) . '円）' : '' }}" />
        <x-managements.form.input name="management_fee" type="number"
            label="管理費{{ $building->management_fee ? '（' . number_format($building->management_fee) . '円）' : '' }}" />
        <x-managements.form.input name="reserve_fund" type="number"
            label="修繕積立金{{ $building->reserve_fund ? '（' . number_format($building->reserve_fund) . '円）' : '' }}" />
    </div>
    <x-managements.form.textarea name="about" name="about" label="備考欄"
        parentClass="about-textarea" />
    <div class="google_map"
        data-address="{{ $building->address1 . $building->address2 }}"
        style="width: 100%; height: 400px; margin-top: 20px;">
    </div>
    @if (Auth::guard('admin')->check() &&
            Auth::guard('admin')->user()?->canBuildingImport() &&
            $building->import_files->count())
        <div class="second-container">
            <div class="title">取込ファイル</div>
            <ul class="import-file-list">
                @foreach ($building->import_files as $importFile)
                    <li style="margin-bottom: 4px;">
                        <a class="dummy-link"
                            href="{{ route('admin.building.import_files.download', [\Crypt::encrypt($building->id), $importFile->encrypt_id]) }}">
                            {{ $importFile->file_name }}
                            @if ($importFile->created_at)
                                _{{ $importFile->created_at->format('Y/m/d') }}
                            @endif
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif
    @if ($authAdmin?->canBuildingImport())
        <div class="second-container" style="margin-top: 40px;">
            <div class="title" style="color: #b91c1c;">物件情報を所有者丸ごと削除する</div>
            <p style="color: #b91c1c;font-size: 12px;margin-bottom: 15px;">
                ※この操作は取り消せません。削除を実行する場合は、スタッフパスワードを入力してください。
            </p>
            <button class="basic-btn red active" data-building-delete-trigger
                data-confirm-message="{{ $building->name }}を削除します。よろしいですか？"
                data-confirm-warning="削除するにはスタッフパスワードを入力してください。" type="button"
                style="width: 220px;">
                物件を削除する
            </button>
        </div>
    @endif
</div>
