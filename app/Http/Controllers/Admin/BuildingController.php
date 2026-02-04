<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Services\BuildingService;
use App\Services\BuildingImportFileService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Services\BuildingOwnerExportService;
use Illuminate\Support\Facades\Auth;

class BuildingController extends Controller
{
    /**
     * 代理店一覧画面 (index)
     */
    public function index(Request $request)
    {
        $param = \CommonHelper::returnParam($request);
        $buildings = BuildingService::get_all_data($param, true);
        return view('admin.building.list', compact('buildings', 'param'));
    }

    /**
     * 代理店作成画面 (create)
     */
    public function create()
    {
        return view('admin.building.create');
    }

    /**
     * 代理店保存処理 (store)
     */
    public function store(Request $request)
    {
        return \ModelHelper::handle_action(null, function () use ($request) {
            $create_data = $request->all();
            /** @var \App\Models\Admin|null $adminUser */
            $adminUser = Auth::guard('admin')->user();
            if (!$adminUser?->canUploadBrochure()) {
                unset($create_data['brochure_file_path_file'], $create_data['brochure_file_path']);
            }
            $create_data = \ValidationHelper::save_files($create_data, 'building');
            if (!$adminUser?->canUploadBrochure()) {
                unset($create_data['brochure_file_path']);
            }
            $building = BuildingService::create_data($create_data);
            return redirect()->route('admin.building.edit', [
                \Crypt::encrypt($building['id']),
                'is_upsert' => true
            ])->with('success', '登録しました');
        });
    }

    /**
     * 代理店編集画面 (edit)
     */
    public function edit($building_encrypt_id, Request $request)
    {
        return \ModelHelper::handle_action($building_encrypt_id, function ($building_id) {
            $building = BuildingService::get_data($building_id, null);
            if (!$building) return redirect()->route('admin.building.index')->with('error', 'データが取得できませんでした');
            $building->load('import_files');
            return view('admin.building.edit', compact('building'));
        }, 'データが取得できませんでした');
    }

    /**
     * 代理店更新処理 (update)
     */
    public function update(Request $request, $building_encrypt_id)
    {
        return \ModelHelper::handle_action($building_encrypt_id, function ($building_id) use ($request) {
            $update_data = $request->all();
            /** @var \App\Models\Admin|null $adminUser */
            $adminUser = Auth::guard('admin')->user();
            if (!$adminUser?->canUploadBrochure()) {
                unset($update_data['brochure_file_path_file'], $update_data['brochure_file_path']);
            }
            $update_data = \ValidationHelper::save_files($update_data, 'building');
            if (!$adminUser?->canUploadBrochure()) {
                unset($update_data['brochure_file_path']);
            }
            BuildingService::update_data($building_id, $update_data);
            return redirect()->route('admin.building.edit', [
                \Crypt::encrypt($building_id),
                'is_upsert' => true
            ])->with('success', '更新しました');
        });
    }

    /**
     * 物件・部屋情報のExcel出力
     */
    public function download($building_encrypt_id)
    {
        return \ModelHelper::handle_action($building_encrypt_id, function ($building_id) {
            $building = BuildingService::get_detail_with_relations($building_id);

            if (!$building) {
                return redirect()->route('admin.building.index')->with('error', 'データが取得できませんでした');
            }
            $prepared = BuildingOwnerExportService::prepareFromBuildingModel($building);

            if (empty($prepared['rows'])) {
                return redirect()->route('admin.building.index')->with('error', '出力対象のデータがありません');
            }

            $baseName = $building->name ?: ('building_' . $building->id);
            $safeName = preg_replace('/[\\\\\/\:\*\?\"<>\|]/', '_', $baseName);
            $fileName = $safeName . '_' . now()->format('Ymd') . '.xlsx';

            return BuildingOwnerExportService::stream($prepared, $fileName);
        });
    }

    public function downloadImportFile($building_encrypt_id, $file_encrypt_id)
    {
        return \ModelHelper::handle_action($building_encrypt_id, function ($building_id) use ($file_encrypt_id) {
            try {
                $file_id = \Crypt::decrypt($file_encrypt_id);
            } catch (\Throwable $th) {
                return redirect()->route('admin.building.edit', [\Crypt::encrypt($building_id)])->with('error', 'ファイルが取得できませんでした');
            }

            $importFile = BuildingImportFileService::get_data($file_id, ['building_id' => $building_id]);
            if (!$importFile) {
                return redirect()->route('admin.building.edit', [\Crypt::encrypt($building_id)])->with('error', 'ファイルが取得できませんでした');
            }

            /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
            $disk = Storage::disk('public');
            if (!$disk->exists($importFile->stored_file_path)) {
                return redirect()->route('admin.building.edit', [\Crypt::encrypt($building_id)])->with('error', 'ファイルが存在しません');
            }

            return $disk->download($importFile->stored_file_path, $importFile->file_name);
        }, 'ファイルが取得できませんでした');
    }

    /**
     * 物件削除処理 (destroy)
     */
    public function destroy(Request $request, $building_encrypt_id)
    {
        return \ModelHelper::handle_action($building_encrypt_id, function ($building_id) use ($request) {
            $request->validate([
                'password' => ['required', 'string'],
            ], [], [
                'password' => 'パスワード',
            ]);

            /** @var \App\Models\Admin|null $adminUser */
            $adminUser = Auth::guard('admin')->user();

            if (!$adminUser) {
                return redirect()->route('admin.building.index')->with('error', '権限がありません');
            }

            if (!Hash::check($request->input('password'), $adminUser->password)) {
                return redirect()->back()->with('error', 'パスワードが一致しません');
            }

            if (!BuildingService::delete_data($building_id)) {
                return redirect()->back()->with('error', '削除に失敗しました');
            }

            return redirect()->route('admin.building.index')->with('error', '物件を削除しました');
        }, '削除に失敗しました');
    }
}
