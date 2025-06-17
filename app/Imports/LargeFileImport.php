<?php

namespace App\Imports;

use maatwebsite\excel\Concerns\WithHeadingRow;

class LargeFileImport implements WithHeadingRow
{
    public function onRow(Row $row)
    {
        dd($row);
        $rowIndex = $row->getIndex(); // 行番号
        $rowData = $row->toArray();   // 行の内容（連想配列）
        dd($rowData);
        // ここで処理する（例：ログ出力）
        \Log::info("Row {$rowIndex}: ", $rowData);

        // 例：DB保存など
        // Model::create([...]);
    }
}
