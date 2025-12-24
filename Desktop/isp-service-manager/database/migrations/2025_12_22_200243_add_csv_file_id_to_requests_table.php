<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->foreignId('csv_file_id')
                ->nullable()
                ->after('id')
                ->constrained('csv_files')
                ->nullOnDelete(); // اگر CSV حذف شد، تاریخچه درخواست‌ها باقی بماند

            $table->index('csv_file_id');
        });
    }

    public function down(): void
    {
        Schema::table('requests', function (Blueprint $table) {
            $table->dropIndex(['csv_file_id']);
            $table->dropConstrainedForeignId('csv_file_id');
        });
    }
};
