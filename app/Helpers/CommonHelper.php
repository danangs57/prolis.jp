<?php

namespace App\Helpers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\File;
use App\Models\Factory;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use App\Mail\RegisterMail;
use App\Enums\SelectTrashTypeEnum;

class CommonHelper
{
    /**
     * Fileをストレージに保存し、パスを返す
     *
     * @param object $file
     * @param string $pathName
     * @return string
     */
    public static function fileRegister($file, $display_type_id, $type_id, $fileName = null)
    {
        if (!$file) return null;
        $displayTypePath = config("const.master.FILE.DISPLAY_TYPE_PATHS")[$display_type_id];
        $typePath = config("const.master.FILE.TYPE_PATHS")[$type_id];

        $dirPath = $displayTypePath . $typePath;

        $extension = $file->getClientOriginalExtension();
        $uniqId = uniqid(bin2hex(random_bytes(1)));
        $fileName = $fileName ?? "$uniqId.$extension";
        $file->storeAs($dirPath, $fileName);
        return $fileName;
    }
    /**
     * FILEのstorageパスを取得してくる。
     */
    public static function get_file_path($fileId, $isStorage = false)
    {
        if (!$fileId) return null;
        $file = $file ?? File::getData($fileId);
        $displayTypePath = config("const.master.FILE.DISPLAY_TYPE_PATHS")[$file["display_type_id"]];
        $typePath = config("const.master.FILE.TYPE_PATHS")[$file["type_id"]];
        if ($isStorage) return $displayTypePath . $typePath . $file['slug'];

        $path = $file["display_type_id"] == 1 ? asset("storage/$typePath" . $file['slug']) : storage_path($displayTypePath . $typePath . $file['slug']);
        return $path;
    }
    /**
     * FILEを取得してくる。
     */
    public static function getFile($fileId, $isStorage = false)
    {
        $file = $fileId ? File::getData($fileId) : null;
        return $file;
    }
    /**
     * フロント画面のイメージ画像のDomを返す
     */
    public static function getFrontImgDom($file)
    {
        if (!$file) return null;
        $displayTypePath = config("const.master.FILE.DISPLAY_TYPE_PATHS")[$file["display_type_id"]];
        $typePath = config("const.master.FILE.TYPE_PATHS")[$file["type_id"]];

        $path = $file["display_type_id"] == 1 ? asset("storage/$typePath" . $file['slug']) : storage_path($displayTypePath . $typePath . $file['slug']);
        $html = '<img src="' .  $path . '" alt="' . $file['name'] . '">';
        return $html;
    }

    /**
     * 特定の文字列から、スタートと、終わりの文字を指定し、間を返す
     *
     * @return string
     */
    public static function returnSubstr($text, $startText, $endText)
    {
        $startNumber = mb_strpos($text, $startText) + mb_strlen($startText);
        $endStartText = mb_substr($text, $startNumber);
        $endNumber = mb_strpos($endStartText, $endText);
        $substrText = mb_substr($text, $startNumber, $endNumber, 'UTF8');

        return $substrText;
    }

    /**
     * log.txtファイルに、ログを追加
     *
     * @return string
     */
    public static function addLogTxt($data, $title = null)
    {
        // ファイルを追記モードでオープン
        $fh = fopen(public_path() . "/log.txt", "a+");
        // POSTされたデータをすべて取得して、配列として取得
        $str = print_r($data, true);
        // ファイルに追記する
        fputs($fh,  date("Y-m-d H:i:s") . $title . ' ' . $str . "\n");
        // ファイルを閉じる
        fclose($fh);
    }

    /**
     * curlで接続先にアクセスし、resultを返す
     *
     * @return string
     */
    public static function returnCurlResult($url, $data)
    {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }
    /**
     * curlで接続先にアクセスし、resultを返す
     * GETの場合
     *
     * @return string
     */
    public static function returnCurlGetResult($url, $data)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
        curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        $result = curl_exec($ch);
        curl_close($ch);

        return $result;
    }
    /**
     * メールを送るかどうか。envがproductionの時のみ送る
     *
     * @return string
     */
    public static function mailSend($methodName, $data, $returnMail = false)
    {
        if (env('APP_ENV') !== 'production') {
            return false;
        }
        $mainModel = new RegisterMail();
        Mail::send($mainModel->$methodName($data));
    }
    /**
     * sslDecode
     */
    public static function sslDecode(
        $sslText
    ) {
        $sslKey = config('const.config.SSL_KEY');
        $orderId = openssl_decrypt($sslText, 'AES-128-ECB', $sslKey);
        return $orderId;
    }
    /**
     * sslEncode
     */
    public static function sslEncode(
        $orderId,
        $urlEncode = true
    ) {

        $sslKey = config('const.config.SSL_KEY');
        $sslText = openssl_encrypt($orderId, 'AES-128-ECB', $sslKey);
        if ($urlEncode) {
            $sslText = urlencode($sslText);
        }
        return $sslText;
    }
    public static function returnParam($request)
    {
        $param['searches'] = $request->input('searches') ? $request->input('searches') : null;
        $param['sort'] = $request->input('sort') ? $request->input('sort') : null;
        $param['etc_searches'] = $request->input('etc_searches') ? $request->input('etc_searches') : null;


        return $param;
    }
    /**
     * nameの文字列を'[]'で区切り、中身を取ってくるようにする
     *
     * @param array $data
     * @param string $name
     * @return
     */
    public static function arrayReturn($data, $name)
    {
        $data = is_object($data) ? $data->toArray() : $data;
        $columNames = explode('[', $name);
        foreach ($columNames as $columName) {
            $columName = str_replace(']', '', $columName);
            if (!$data) {
            } elseif (array_values($data) === $data) {
                //配列の時
                $data = array_column($data, $columName);
            } else {
                //連想配列の時
                $data = isset($data[$columName]) ? $data[$columName] : null;
            }
        }
        return $data;
    }
}
