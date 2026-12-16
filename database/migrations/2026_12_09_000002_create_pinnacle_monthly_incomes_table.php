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
        if (! Schema::hasTable('pinnacle_monthly_incomes')) {
            Schema::create('pinnacle_monthly_incomes', function (Blueprint $table) {
                $table->id();
                $table->string('memberid')->index();
                $table->string('direct_memberid')->index();
                $table->unsignedInteger('cycle')->default(1);
                $table->unsignedInteger('installment');
                $table->decimal('direct_income', 15, 4)->default(0);
                $table->decimal('rate', 5, 2)->default(5);
                $table->decimal('amount', 15, 4)->default(0);
                $table->timestamp('from_date')->nullable();
                $table->timestamp('to_date')->nullable();
                $table->string('status')->default('Paid');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pinnacle_monthly_incomes');
    }
};
