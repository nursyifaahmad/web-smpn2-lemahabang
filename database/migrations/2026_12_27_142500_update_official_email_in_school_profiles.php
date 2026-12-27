<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('school_profiles') || ! Schema::hasColumn('school_profiles', 'email')) {
            return;
        }

        DB::table('school_profiles')
            ->where(function ($query): void {
                $query->whereNull('email')
                    ->orWhere('email', '')
                    ->orWhereRaw('LOWER(TRIM(email)) = ?', ['smpn02la@gmail.com']);
            })
            ->update([
                'email' => 'info@smpn2lemahabang.sch.id',
                'updated_at' => now(),
            ]);
    }

    public function down(): void
    {
        if (! Schema::hasTable('school_profiles') || ! Schema::hasColumn('school_profiles', 'email')) {
            return;
        }

        DB::table('school_profiles')
            ->whereRaw('LOWER(TRIM(email)) = ?', ['info@smpn2lemahabang.sch.id'])
            ->update([
                'email' => 'smpn02la@gmail.com',
                'updated_at' => now(),
            ]);
    }
};
