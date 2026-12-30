<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('roles')) {
            $exists = DB::table('roles')->where('name', 'super_admin')->exists();
            if (!$exists) {
                DB::table('roles')->insert([
                    'name' => 'super_admin',
                    'display_name' => 'Super Admin',
                    'deskripsi' => 'Akses eksklusif sistem (Audit & Error Log, Manajemen Pengguna) serta override penuh seluruh modul paroki.',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Guard compatibility if a legacy ENUM `role` column exists on MySQL `users` table
        if (Schema::hasTable('users') && Schema::hasColumn('users', 'role') && DB::getDriverName() === 'mysql') {
            $columnInfo = DB::selectOne("SHOW COLUMNS FROM `users` LIKE 'role'");
            if ($columnInfo && isset($columnInfo->Type) && str_starts_with(strtolower($columnInfo->Type), 'enum(')) {
                if (!str_contains($columnInfo->Type, "'super_admin'")) {
                    $updatedEnum = preg_replace(
                        '/\)$/',
                        ",'super_admin')",
                        $columnInfo->Type
                    );
                    if ($updatedEnum) {
                        DB::statement("ALTER TABLE `users` MODIFY COLUMN `role` {$updatedEnum} NOT NULL");
                    }
                }
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('roles') && Schema::hasTable('users')) {
            $superRole = DB::table('roles')->where('name', 'super_admin')->first();
            if ($superRole) {
                $hasUsers = DB::table('users')->where('role_id', $superRole->id)->exists();
                if (!$hasUsers) {
                    DB::table('roles')->where('id', $superRole->id)->delete();
                }
            }
        }
    }
};
