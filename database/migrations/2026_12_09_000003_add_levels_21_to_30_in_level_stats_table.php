<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('level_stats')) {
            return;
        }

        $extraLevels = [
            21 => 0.5,
            22 => 0.4,
            23 => 0.3,
            24 => 0.2,
            25 => 0.1,
            26 => 0.05,
            27 => 0.04,
            28 => 0.03,
            29 => 0.02,
            30 => 0.01,
        ];

        $now = date('Y-m-d H:i:s');
        foreach ($extraLevels as $level => $share) {
            $exists = DB::table('level_stats')->where('level', $level)->exists();
            if (! $exists) {
                DB::table('level_stats')->insert([
                    'level' => $level,
                    'share' => $share,
                    'direct' => 2,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('level_stats')) {
            DB::table('level_stats')->whereBetween('level', [21, 30])->delete();
        }
    }
};
