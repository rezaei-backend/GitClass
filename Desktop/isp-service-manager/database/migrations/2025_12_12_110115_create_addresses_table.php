<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->string('city', 255)->nullable();
            $table->text('street')->nullable();
            $table->text('neighborhood')->nullable();
            $table->text('alley')->nullable();
            $table->text('side_street')->nullable();
            $table->string('house_number', 255)->nullable();
            $table->string('floor', 255)->nullable();
            $table->string('unit', 255)->nullable();
            $table->text('complex')->nullable();

            $table->timestamps(); // استاندارد
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
