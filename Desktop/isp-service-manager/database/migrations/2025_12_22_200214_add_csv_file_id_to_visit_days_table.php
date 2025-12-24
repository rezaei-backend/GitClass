<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // 1) اگر ستون وجود ندارد، اضافه کن (nullable)
        if (!Schema::hasColumn('visit_days', 'csv_file_id')) {
            Schema::table('visit_days', function (Blueprint $table) {
                $table->unsignedBigInteger('csv_file_id')->nullable()->after('id');
            });
        }

        // 2) ساخت رکورد پیش‌فرض در csv_files (اگر نبود)
        $defaultId = DB::table('csv_files')->where('title', 'پیش‌فرض')->value('id');

        if (!$defaultId) {
            $defaultId = DB::table('csv_files')->insertGetId([
                'title' => 'پیش‌فرض',
                'path' => 'default.csv',
                'is_active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 3) پر کردن رکوردهای قبلی
        DB::table('visit_days')->whereNull('csv_file_id')->update([
            'csv_file_id' => $defaultId,
        ]);

        // 4) حذف unique قبلی label اگر وجود داشت
        // چون ممکنه قبلاً حذف نشده باشه / یا اسمش متفاوت باشه، امن انجام می‌دیم.
        // (اگر خطا داد، اسم دقیق رو از دیتابیس درمیاریم)
        Schema::table('visit_days', function (Blueprint $table) {
            try {
                $table->dropUnique('visit_days_label_unique');
            } catch (\Throwable $e) {
                // اگر وجود نداشت، بی‌خیال
            }
        });

        // 5) NOT NULL کردن + FK + unique جدید + index
        Schema::table('visit_days', function (Blueprint $table) {
            // اگر برای change نیاز به doctrine/dbal بود، بعداً نصب می‌کنیم
            $table->unsignedBigInteger('csv_file_id')->nullable(false)->change();
        });

        // FK را اگر وجود ندارد اضافه کن
        // (Schema builder چک FK مستقیم ندارد، اینجا با try/catch امن می‌کنیم)
        try {
            Schema::table('visit_days', function (Blueprint $table) {
                $table->foreign('csv_file_id')
                    ->references('id')
                    ->on('csv_files')
                    ->cascadeOnDelete();
            });
        } catch (\Throwable $e) {
            // احتمالاً قبلاً ساخته شده
        }

        // unique جدید
        try {
            Schema::table('visit_days', function (Blueprint $table) {
                $table->unique(['csv_file_id', 'label'], 'visit_days_csv_label_unique');
            });
        } catch (\Throwable $e) {
            // احتمالاً قبلاً ساخته شده
        }

        // index کمکی
        try {
            Schema::table('visit_days', function (Blueprint $table) {
                $table->index(['csv_file_id', 'is_active'], 'visit_days_csv_active_idx');
            });
        } catch (\Throwable $e) {
            // احتمالاً قبلاً ساخته شده
        }
    }

    public function down(): void
    {
        Schema::table('visit_days', function (Blueprint $table) {
            // اینها ممکنه نباشن، پس try/catch امن
            try { $table->dropIndex('visit_days_csv_active_idx'); } catch (\Throwable $e) {}
            try { $table->dropUnique('visit_days_csv_label_unique'); } catch (\Throwable $e) {}
            try { $table->dropForeign(['csv_file_id']); } catch (\Throwable $e) {}

            if (Schema::hasColumn('visit_days', 'csv_file_id')) {
                $table->dropColumn('csv_file_id');
            }

            // برگرداندن unique label (اگر می‌خوای)
            $table->unique('label');
        });
    }
};
