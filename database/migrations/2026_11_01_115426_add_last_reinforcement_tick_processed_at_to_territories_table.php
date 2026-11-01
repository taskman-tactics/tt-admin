<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('territories', function (Blueprint $table) {
            $table->timestamp('last_reinforcement_tick_processed_at')->nullable()->after('last_awarded_points_at');
        });
    }

    public function down(): void {
        Schema::table('territories', function (Blueprint $table) {
            $table->dropColumn('last_reinforcement_tick_processed_at');
        });
    }
};
