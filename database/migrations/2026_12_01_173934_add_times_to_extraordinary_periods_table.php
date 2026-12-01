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
    Schema::table('extraordinary_periods', function (Blueprint $table) {
        $table->time('start_time')->default('00:05:00')->after('start_date');
        $table->time('end_time')->default('23:55:00')->after('end_date');
    });
}

public function down(): void
{
    Schema::table('extraordinary_periods', function (Blueprint $table) {
        $table->dropColumn(['start_time', 'end_time']);
    });
}
};
