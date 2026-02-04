<?php

namespace App\Helpers;

use App\Models\User;
use App\Models\AdminPasswordHistory;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;
use App\Services\UserService;
use Illuminate\Support\Str;
use Illuminate\Http\UploadedFile;
use App\Models\UserPasswordHistory;
use Illuminate\Support\Arr;

class ValidationHelper
{
    /**
     * ファイルを保存
     * ファイルパスに変換して返す
     */
    public static function save_file($file, $folder_name)
    {
        $path = $file->store($folder_name, 'public');
        return asset('storage/' . $path);
    }


    /**
     * リクエストデータのファイルを保存
     * ファイルパスに変換して返す
     * Keyは_fileを削除して保存
     */
    public static function save_files($request, $folder_name)
    {
        foreach ($request as $key => $file) {
            if (str_ends_with($key, '_file')) {
                $originalKey = $key;
                if ($file instanceof UploadedFile) {
                    $key = substr($key, 0, -5);
                    $request[$key] = self::save_file($file, $folder_name);
                }
                unset($request[$originalKey]);
            }
        }
        return $request;
    }
}
