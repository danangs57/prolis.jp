<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('owners', function (Blueprint $table) {
            $table->id(); // 主キー
            $table->string('name')->nullable()->comment('所有者名');
            $table->string('postal_code')->nullable()->comment('所有者住所（郵便番号）');
            $table->integer('prefecture_type_id')->nullable()->comment('所有者住所（都道府県）（Enum）');
            $table->string('address1')->nullable()->comment('所有者住所（住所1）');
            $table->string('address2')->nullable()->comment('所有者住所（住所2）');
            $table->string('home_phone_number')->nullable()->comment('自宅番号');
            $table->string('mobile_phone_number')->nullable()->comment('携帯番号');
            $table->string('employer_name')->nullable()->comment('勤務先名・所属先');
            $table->string('employer_phone_number')->nullable()->comment('勤務先番号');
            $table->text('employer_memo')->nullable()->comment('勤務先メモ');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
