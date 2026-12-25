<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('headmasters', function (Blueprint $table) {
            $table->text('quote')->nullable()->after('bio');
            $table->string('birth_place_date')->nullable()->after('nip');
            $table->text('address')->nullable()->after('birth_place_date');
            $table->string('religion')->nullable()->after('address');
            $table->string('rank_group')->nullable()->after('religion');
            $table->text('education')->nullable()->after('rank_group');
        });
    }

    public function down(): void
    {
        Schema::table('headmasters', function (Blueprint $table) {
            $table->dropColumn([
                'quote',
                'birth_place_date',
                'address',
                'religion',
                'rank_group',
                'education',
            ]);
        });
    }
};
