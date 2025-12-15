<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('requests', function (Blueprint $table) {
        $table->bigIncrements('id');

        // تلفن ثابت و موبایل
        $table->char('phone', 10);           // از مرحله ۱ و سشن
        $table->string('mobile', 15)->nullable(); // از مرحله ۲ و سشن

        // اطلاعات شخصی
        $table->char('national_id', 10);
        $table->string('first_name', 50);
        $table->string('last_name', 50);
        $table->string('father_name', 50)->nullable();
        $table->date('birth_date')->nullable();
        $table->string('national_card_image', 255)->nullable();

        // آدرس
        $table->text('address');
        $table->string('plaque', 20)->nullable();
        $table->char('postal_code', 10)->nullable();

        // سرویس انتخابی
        $table->foreignId('service_id')->constrained('services')->restrictOnDelete();

        $table->string('bank_receipt_image', 255)->nullable();

        // سرویس فعلی کاربر
        $table->enum('current_provider', ['mokhaberat', 'other', 'none'])->default('none');
        $table->string('current_panel_image', 255)->nullable();
        $table->unsignedSmallInteger('current_days_left')->nullable();     // 1-365
        $table->unsignedInteger('current_traffic_left_mb')->nullable();    // به MB

        // حضور کارشناس
        $table->date('visit_date');
        $table->enum('visit_period', ['morning', 'evening']);

        // لاگ کاربر
        $table->string('submit_ip', 45);
        $table->string('submit_user_agent', 255);

        // وضعیت مدیریتی
        $table->enum('status', ['new', 'in_review', 'processing', 'done', 'canceled'])->default('new');
        $table->boolean('is_seen')->default(false);

        $table->timestamps();

        // ایندکس‌ها
        $table->index('service_id');
        $table->index('status');
        $table->index('created_at');
    });
}

public function down(): void
{
    Schema::dropIfExists('requests');
}

};
