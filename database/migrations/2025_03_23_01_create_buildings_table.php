<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('buildings', function (Blueprint $table) {
            $table->id(); // 主キー

            $table->string('name')->comment('物件名');
            $table->string('postal_code')->nullable()->comment('郵便番号');
            $table->integer('prefecture_type_id')->nullable()->comment('都道府県（Enum）');
            $table->string('address1')->nullable()->comment('住所1');
            $table->string('address2')->nullable()->comment('住所2');
            $table->string('built_date')->nullable()->comment('築年月日（西暦表記）');
            $table->integer('structure_type_id')->nullable()->comment('構造（Enum）');
            $table->integer('floor_count')->nullable()->comment('階層数');
            $table->integer('unit_count')->nullable()->comment('戸数');
            $table->string('nearest_station')->nullable()->comment('最寄り駅');
            $table->string('brochure_file_path')->nullable()->comment('パンフレットファイルのパス');

            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buildings');
    }
};
