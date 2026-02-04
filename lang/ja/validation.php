<?php
return [
    'required' => '「:attribute」は必須です。',
    'unique' => '「:attribute」は既に存在します。',
    'string' => '「:attribute」は文字列で入力してください。',
    'email' => '「:attribute」の形式が正しくありません。',
    'min' => [
        'string' => '「:attribute」は[:min]文字以上で入力してください。',
    ],
    'max' => [
        'string' => '「:attribute」は[:max]文字以内で入力してください。',
    ],
    'attributes' => [
        'name' => '名前',
        'email' => 'メールアドレス',
        'password' => 'パスワード',
        'manager_name' => '担当者名',
    ],
];
