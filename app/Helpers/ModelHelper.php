<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class ModelHelper
{
    /**
     * 連想配列とDBのカラム名一覧を入れ、適応するもの以外は削除する。
     *
     * @param array $data
     * @param string $modelName
     * @return array
     */
    public static function dbColumFilter(array $data, string $modelName)
    {
        $modelColumNames = Schema::connection('mysql')->getColumnListing($modelName);
        $results = array_filter($data, function ($element) use ($modelColumNames) {
            return in_array($element, $modelColumNames);
        }, ARRAY_FILTER_USE_KEY);
        foreach ($results as $key => $result) {
            $results[$key] = $result ? preg_replace("/(^\s+)|(\s+$)/u", "", $result) : $result;
        }
        return $results;
    }

    /**
     * dataを$whereに対応して検索アンドソートをする
     * 要素が配列ならwhereIn、ストリングなら対応した等号記号で検索する。
     *
     * @param object $data
     * @param array $where
     * @return object
     */
    public static function dbSearch(object $data, $where)
    {
        if (!$where) {
            return  $data;
        }
        if (!empty($where['searches'])) {
            foreach ($where['searches'] as $key => $value) {
                if ($value == null || !isset($value)) continue;
                //値が配列じゃなければ
                if (!is_array($value)) {
                    $keys = explode('/', $key);
                    $key = $keys[0];
                    $sign = isset($keys[1]) ? $keys[1] : '=';
                    //部分一致判断
                    if ($sign == "%LIKE%") {
                        $value = "%$value%";
                        $sign = "LIKE";
                    }
                    if ($sign == "null" && $value == 1) {
                        //null
                        $data = $data->whereNull($key);
                    } else if ($sign == "null") {
                        //nullでない
                        $data = $data->whereNotNull($key);
                    } else {
                        //　配列でも連想配列でもなかった場合
                        $data = $data->where($key, $sign, $value);
                    }
                } elseif (array_values($value) === $value) {
                    //配列だった場合。
                    $keys = explode('/', $key);
                    $key = $keys[0];
                    if (isset($keys[1])) {
                        $data = $data->whereNotIn($key, $value);
                    } else {
                        $data = $data->whereIn($key, $value);
                    }
                }
            }
        }
        return $data;
    }

    /**
     * dataを$whereに対応して検索アンドソートをする
     * 要素が配列ならwhereIn、ストリングなら対応した等号記号で検索する。
     *
     * @param object $data
     * @param array $where
     * @return object
     */
    public static function dbSearchAndSort(object $data, $where)
    {
        if (!$where) {
            $data = $data->orderBy('id', 'desc');
            return  $data;
        }
        $data = self::dbSearch($data, $where);
        $data = empty($where['sort']['name'])
            ? $data->orderBy('id', 'desc')
            : $data->orderBy($where['sort']['name'], $where['sort']['order']);

        return $data;
    }

    /**
     * upsert時に必要なvalueがなければその配列を削除
     *
     * @param [type] $upsertData
     * @param [type] $requiredKeys
     * @return void
     */
    public static function upsertFilter($upsertData, $requiredKeys)
    {
        if (!is_array($upsertData)) return [];
        foreach ($upsertData as $key => $value) {
            $isDelete = false;
            foreach ($requiredKeys as $requiredKey) {
                if (!@$value[$requiredKey]) $isDelete = true;
            }
            if ($isDelete) unset($upsertData[$key]);
        }
        return $upsertData;
    }

    /**
     * 下記を実行
     * DBのトランザクション/idを復号化/actionを実行
     *
     * エラーが発生したらエラーメッセージを返す/エラーが発生しなかったらDBのトランザクションをコミット
     *
     * actionの戻り値を返す
     */
    public static function handle_action($encrypt_id, callable $action, $error_message = 'エラーが発生しました')
    {
        DB::beginTransaction();
        try {
            if (!request()->isMethod('get')) {
                // Session::regenerateToken();
            }
            $id = $encrypt_id ? \Crypt::decrypt($encrypt_id) : null;
            if (!$id && $encrypt_id) return redirect()->back()->with('error', 'データが取得できませんでした');
            $result = $action($id);
            DB::commit();
            return $result;
        } catch (\Throwable $th) {
            DB::rollBack();
            if (env('APP_DEBUG') == 'true') {
                dd($th);
            }
            return redirect()->back()->with('error', $error_message);
        }
    }
    /**
     * 下記を実行
     * DBのトランザクション/idを復号化/actionを実行
     *
     * エラーが発生したらエラーメッセージを返す/エラーが発生しなかったらDBのトランザクションをコミット
     *
     * actionの戻り値を返す
     * API形式で返す
     */
    public static function handle_action_api($encrypt_id, callable $action, $error_message = 'エラーが発生しました')
    {
        DB::beginTransaction();
        try {
            $id = $encrypt_id ? \Crypt::decrypt($encrypt_id) : null;
            if (!$id && $encrypt_id) return response()->json(['success' => false, 'message' => 'データが取得できませんでした']);
            $result = $action($id);
            DB::commit();
            return $result;
        } catch (\Throwable $th) {
            dd($th);
            DB::rollBack();
            if (env('APP_DEBUG') == 'true') {
                dd($th);
            }
            return response()->json(['success' => false, 'message' => $error_message]);
        }
    }
}
