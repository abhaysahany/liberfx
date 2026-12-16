<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('upline_members')) {
            return;
        }

        Schema::table('upline_members', function (Blueprint $table) {
            $after = 'upline_20';
            for ($i = 21; $i <= 30; $i++) {
                $col = 'upline_'.$i;
                if (! Schema::hasColumn('upline_members', $col)) {
                    $table->string($col)->nullable()->after($after);
                }
                $after = $col;
            }
        });

        // Backfill upline_21..30 for existing members from their upline_20's upline_1..10
        DB::table('upline_members')
            ->whereNotNull('upline_20')
            ->orderBy('id')
            ->chunkById(500, function ($rows) {
                $upline20Ids = $rows->pluck('upline_20')->filter()->unique()->values();
                $ancestors = DB::table('upline_members')
                    ->whereIn('memberid', $upline20Ids)
                    ->get()
                    ->keyBy('memberid');

                foreach ($rows as $row) {
                    $anc = $ancestors->get($row->upline_20);
                    if (! $anc) {
                        continue;
                    }

                    $update = [];
                    for ($k = 1; $k <= 10; $k++) {
                        $src = 'upline_'.$k;
                        $dst = 'upline_'.(20 + $k);
                        if (! empty($anc->$src)) {
                            $update[$dst] = $anc->$src;
                        }
                    }

                    if (! empty($update)) {
                        DB::table('upline_members')->where('id', $row->id)->update($update);
                    }
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('upline_members')) {
            return;
        }

        Schema::table('upline_members', function (Blueprint $table) {
            $cols = [];
            for ($i = 21; $i <= 30; $i++) {
                $col = 'upline_'.$i;
                if (Schema::hasColumn('upline_members', $col)) {
                    $cols[] = $col;
                }
            }
            if (! empty($cols)) {
                $table->dropColumn($cols);
            }
        });
    }
};
