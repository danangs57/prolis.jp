<x-managements.container>
    <x-managements.main sideSubName="物件取り込み">
        <div class="import_container sp_container">
            <form style="display: flex;align-items: end;margin-left: 30px;"
                action="{{ route('admin.building_import.import') }}"
                method="post" enctype="multipart/form-data">
                @csrf
                <div class="import_container_in">
                    <div class="import_container_back_white">
                        <div class="import_container_back_white_in">
                            <div class="head_title flex"
                                style="align-items: center;">
                                <p class="material-icons"
                                    style="font-size: 40px;padding-right: 0px;">
                                    upload_file
                                </p>
                                <div>
                                    <p
                                        style="text-align: center;font-weight: bold;font-size: 20px;">
                                        物件取り込み</p>
                                </div>
                            </div>
                            <p
                                style="text-align: center;font-size: 14px;margin-bottom: 10px;">
                                Excel・登記簿PDF格納のフォルダに対応しています</p>
                            <div
                                style="width:100%;display:flex;justify-content:center;margin-bottom: 10px;">
                                <div class="drop_area">
                                    <p>こちらにExcel・フォルダをドラッグ＆ドロップしてください。</p>
                                </div>
                            </div>
                            <p class="file_name"
                                style="display: none;text-align: center;margin: 5px 0px;font-size: 16px;font-weight: bold;">
                            </p>
                            <p style="display: none;">
                                <input name="import_files[]" type="file"
                                    style="border:none"
                                    accept=".pdf,.csv,.xlsx,.xls"
                                    webkitdirectory directory multiple>
                                <input name="import_folder_name" type="hidden"
                                    value="">
                            </p>
                            <button class="basic-btn active js-upload-btn"
                                type="submit"
                                style="display: block;margin: 15px auto;width: 150px;">
                                <span class="spinner" aria-hidden="true"></span>
                                <span class="btn-label">アップロード</span>
                            </button>
                            <p class="upload-delay-message"
                                style="text-align:center;margin-top:-10px;height: 20px;">
                            </p>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </x-managements.main>
</x-managements.container>
