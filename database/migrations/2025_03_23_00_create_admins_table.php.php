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
            $table->string('password')->comment('パスワード（ハッシュ化）');

            $table->string('avatar_image_path')->nullable()->comment('アバター画像パス');
            $table->string('company')->nullable()->comment('会社名');
            $table->string('address')->nullable()->comment('住所');
            $table->string('invoice_no')->nullable()->comment('インボイス登録番号');
            $table->string('tel')->nullable()->comment('電話番号');

            $table->string('terms_file_path')->nullable()->comment('利用規約ファイルパス（PDFなど）');
            $table->text('rule')->nullable()->comment('利用規約URLや記述内容');

            $table->string('agent_image_path')->nullable()->comment('代理店画像（画面表示用）');
            $table->string('contact_email')->nullable()->comment('問い合わせメールアドレス');

            $table->string('manager_name')->comment('管理担当者名');

            $table->text('product_delivery_time')->nullable()->comment('商品のお届け時期');
            $table->text('payment_method_and_timing')->nullable()->comment('支払い方法とタイミング');
            $table->text('about_returns_exchanges_cancellations')->nullable()->comment('返品・交換・キャンセルについて');
            $table->text('return_date')->nullable()->comment('返品期限');
            $table->text('return_shipping')->nullable()->comment('返品送料');
            $table->text('product_information_etc')->nullable()->comment('商品情報その他');
            $table->text('secondhand_dealer')->nullable()->comment('古物商情報');

            $table->boolean('is_sale_passed_to_parent')->default(false)->comment('売上を親に渡すか');

            $table->boolean('is_enabled')->default(true)->comment('有効フラグ/論理削除は別');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
