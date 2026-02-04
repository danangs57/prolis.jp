<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id(); // 主キー

            $table->string('email')->unique()->comment('メールアドレス（ログイン用）');
            $table->string('employee_number')->unique()->comment('社員No');
            $table->string('password')->comment('パスワード（ハッシュ化）');

            $table->string('name')->comment('名前');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
