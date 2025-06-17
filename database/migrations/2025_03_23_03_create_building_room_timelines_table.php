<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('building_room_timelines', function (Blueprint $table) {
            $table->id(); // 主キー

            $table->foreignId('admin_id')->constrained('admins')->onDelete('cascade')->comment('管理者ID');
            $table->foreignId('building_room_id')->constrained('building_rooms')->onDelete('cascade')->comment('物件号室ID');
            $table->integer('content_type_id')->comment('コンテンツ種別（Enumで管理）');
            $table->text('content')->nullable()->comment('コンテンツ内容');

            $table->timestamps();
            $table->softDeletes(); // 論理削除用の deleted_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('building_room_timelines');
    }
};
