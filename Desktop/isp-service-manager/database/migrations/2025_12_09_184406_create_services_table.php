<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
public function up(): void
{
    Schema::create('services', function (Blueprint $table) {
        $table->id();
        $table->string('title', 100);
        $table->text('description')->nullable();
        $table->unsignedInteger('price')->nullable();
        $table->enum('payment_type', ['online', 'bank_receipt', 'postpaid'])->default('online');
        $table->boolean('is_active')->default(true);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('services');
}

};
