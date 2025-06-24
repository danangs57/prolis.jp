<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('building_room_memos', function (Blueprint $table) {
            $table->id(); // 主キー

            $table->foreignId('building_room_id')->constrained('building_rooms')->onDelete('cascade')->comment('物件号室ID');
            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade')->comment('登録者ID');

            $table->integer('status_type_id')->nullable()->comment('ステータス（Enum）');
            $table->integer('phone_support_human_type_id')->nullable()->comment('電話対応者（Enum）');
            $table->text('memo_content')->nullable()->comment('メモ内容');

            $table->timestamps();
            $table->softDeletes(); // 論理削除用の deleted_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('building_room_memos');
    }
};
