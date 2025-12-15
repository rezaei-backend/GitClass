<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up(): void
{
    Schema::create('admin_logs', function (Blueprint $table) {
        $table->bigIncrements('id');

        $table->foreignId('admin_id')->constrained('admins')->cascadeOnDelete();
        $table->foreignId('request_id')->nullable()->constrained('requests')->nullOnDelete();

        $table->enum('action_type', [
            'login',
            'logout',
            'view_request',
            'update_request',
            'change_status',
            'update_service',
            'other',
        ]);

        $table->text('description')->nullable();
        $table->string('ip_address', 45)->nullable();
        $table->string('user_agent', 255)->nullable();

        $table->dateTime('created_at')->useCurrent();

        $table->index('admin_id');
        $table->index('request_id');
    });
}

public function down(): void
{
    Schema::dropIfExists('admin_logs');
}

};
