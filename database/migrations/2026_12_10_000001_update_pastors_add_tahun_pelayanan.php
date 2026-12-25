<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pastors', function (Blueprint $table) {
            $table->unsignedSmallInteger('tahun_mulai')->default((int) date('Y'))->after('tahbisan_date');
            $table->unsignedSmallInteger('tahun_selesai')->nullable()->after('tahun_mulai');

            if (Schema::hasColumn('pastors', 'status_pelayanan')) {
                $table->dropIndex(['status_pelayanan']);
                $table->dropColumn('status_pelayanan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('pastors', function (Blueprint $table) {
            if (!Schema::hasColumn('pastors', 'status_pelayanan')) {
                $table->enum('status_pelayanan', ['aktif', 'purnatugas', 'almarhum', 'pindah'])
                    ->default('aktif')
                    ->index()
                    ->after('tahbisan_date');
            }

            $table->dropColumn(['tahun_mulai', 'tahun_selesai']);
        });
    }
};
