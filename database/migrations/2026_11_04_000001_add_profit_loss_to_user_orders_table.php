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
        if (Schema::hasTable('user_orders') && !Schema::hasColumn('user_orders', 'profit_loss')) {
            Schema::table('user_orders', function (Blueprint $table) {
                $table->decimal('profit_loss', 15, 4)->default(0)->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('user_orders') && Schema::hasColumn('user_orders', 'profit_loss')) {
            Schema::table('user_orders', function (Blueprint $table) {
                $table->dropColumn('profit_loss');
            });
        }
    }
};

