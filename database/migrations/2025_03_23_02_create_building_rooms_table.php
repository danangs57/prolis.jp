<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('building_rooms', function (Blueprint $table) {
            $table->id(); // 主キー
            $table->foreignId('building_id')->constrained('buildings')->onDelete('cascade')->comment('物件ID');
            $table->foreignId('charge_admin_id')->nullable()->constrained('admins')->onDelete('cascade')->comment('担当者ID');

            $table->string('room_number')->comment('号室');
            $table->float('area')->nullable()->comment('㎡');

            $table->foreignId('owner_id')->constrained('owners')->onDelete('cascade')->comment('所有者ID');

            $table->decimal('contract_price', 10, 2)->nullable()->comment('成約価格');
            $table->integer('status_type_id')->nullable()->comment('荷電管理用のステータス（Enum）');
            $table->string('co_owner_name')->nullable()->comment('共有名義者（例：奥様）');
            $table->text('free_note')->nullable()->comment('フリーメモ欄（所有者用）');

            $table->text('search_note')->nullable()->comment('検索用メモ欄');
            $table->boolean('is_reminder')->default(false)->comment('リマインドフラグ');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('building_rooms');
    }
};
