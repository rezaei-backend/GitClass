<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            // price: چون گفتی VARCHAR کردی
            $table->string('price', 255)->nullable()->change();

            // payment_type: مقادیر جدید مطابق مدل
            $table->enum('payment_type', ['prepaid', 'postpaid', 'receipt'])
                  ->default('prepaid')
                  ->change();

            // اگر description رو اجباری کردی ولی ستون nullable هست،
            // یا توی ولیدیشن nullable کن یا اینجا nullable رو بردار (فعلاً دست نزن)
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedInteger('price')->nullable()->change();
            $table->enum('payment_type', ['online', 'bank_receipt', 'postpaid'])
                  ->default('online')
                  ->change();
        });
    }
};
