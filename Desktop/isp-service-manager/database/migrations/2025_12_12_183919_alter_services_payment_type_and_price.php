<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        /*
         |----------------------------------------------------------
         | 1) پاکسازی داده‌ها برای سازگاری با enum جدید
         |----------------------------------------------------------
         */
        DB::statement("UPDATE services SET payment_type='receipt' WHERE payment_type='bank_receipt'");
        DB::statement("UPDATE services SET payment_type='prepaid' WHERE payment_type='online'");
        DB::statement("UPDATE services SET payment_type='prepaid' WHERE payment_type IS NULL OR payment_type=''");

        /*
         |----------------------------------------------------------
         | 2) تغییر ساختار ستون‌ها
         |----------------------------------------------------------
         */
        Schema::table('services', function (Blueprint $table) {
            // price
            $table->string('price', 255)->nullable()->change();

            // payment_type (enum جدید)
            $table->enum('payment_type', ['prepaid', 'postpaid', 'receipt'])
                  ->default('prepaid')
                  ->change();
        });
    }

public function down(): void
{
    // 1) اول از enum خارجش کن که آپدیت‌ها گیر نکنن
    Schema::table('services', function (Blueprint $table) {
        $table->string('payment_type', 50)->default('online')->change();
    });

    // 2) حالا map کن
    DB::statement("UPDATE services SET payment_type='bank_receipt' WHERE payment_type='receipt'");
    DB::statement("UPDATE services SET payment_type='online' WHERE payment_type='prepaid'");
    DB::statement("UPDATE services SET payment_type='online' WHERE payment_type IS NULL OR payment_type=''");

    // 3) برگردون به enum قبلی + price
    Schema::table('services', function (Blueprint $table) {
        $table->unsignedInteger('price')->nullable()->change();

        $table->enum('payment_type', ['online', 'bank_receipt', 'postpaid'])
              ->default('online')
              ->change();
    });
}
};
