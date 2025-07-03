<x-managements.container>
    <x-managements.main sideName="物件取り込み">
        <div class="import_container">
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
                                    file_upload
                                </p>
                                <div>
                                    <p
                                        style="text-align: center;font-weight: bold;font-size: 20px;">
                                        自動読み込み</p>
                                    <p style="text-align: center;">「.PDF」 or
                                        「.CSV」
                                    </p>
                                </div>
                            </div>
                            <div class="drop_area">
                                <p>こちらにPDF or CSVのデータをドラッグ＆ドロップしてください。</p>
                            </div>
                            <p class="file_name"
                                style="display: none;text-align: center;margin: 5px 0px;font-size: 16px;font-weight: bold;">
                            </p>
                            <p style="display: none;">
                                <input name="import_file" type="file"
                                    style="border:none" accept=".pdf,.csv">
                            </p>
                            <button class="basic-btn active"
                                style="display: block;margin: 15px auto;width: 150px;">
                                アップロード
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </x-managements.main>
</x-managements.container>
