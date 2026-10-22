<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void {
        Schema::table('teams', function (Blueprint $table) {
            $table->string('icon_url')->nullable()->after('color');
            $table->string('avatar_url')->nullable()->after('icon_url');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn(['icon_url', 'avatar_url']);
        });
    }
};
