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

            $table->string('room_number')->comment('号室');
            $table->float('area')->nullable()->comment('㎡');
            $table->string('owner_name')->nullable()->comment('所有者名');
            $table->string('owner_postal_code')->nullable()->comment('所有者住所（郵便番号）');
            $table->integer('owner_prefecture_type_id')->nullable()->comment('所有者住所（都道府県）（Enum）');
            $table->string('owner_address1')->nullable()->comment('所有者住所（住所1）');
            $table->string('owner_address2')->nullable()->comment('所有者住所（住所2）');
            $table->string('owner_home_phone_number')->nullable()->comment('自宅番号');
            $table->string('owner_mobile_phone_number')->nullable()->comment('携帯番号');
            $table->string('owner_employer_name')->nullable()->comment('勤務先名・所属先');
            $table->string('owner_employer_phone_number')->nullable()->comment('勤務先番号');
            $table->text('owner_employer_memo')->nullable()->comment('勤務先メモ');
            $table->decimal('contract_price', 10, 2)->nullable()->comment('成約価格');
            $table->integer('status_type_id')->nullable()->comment('荷電管理用のステータス（Enum）');
            $table->string('co_owner_name')->nullable()->comment('共有名義者（例：奥様）');
            $table->text('free_note')->nullable()->comment('フリーメモ欄');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('building_rooms');
    }
};
