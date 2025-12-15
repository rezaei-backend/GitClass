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
    Schema::create('admins', function (Blueprint $table) {
        $table->id();
        $table->string('username', 50)->unique();
        $table->string('password'); // bcrypt
        $table->string('full_name', 100)->nullable();
        $table->string('email', 100)->nullable();
        $table->boolean('is_active')->default(true);
        $table->dateTime('last_login_at')->nullable();
        $table->dateTime('last_logout_at')->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('admins');
}

};
