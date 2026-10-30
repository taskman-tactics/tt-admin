<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('submissions', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('discord_thread_id');
            $table->string('screenshot_url')->nullable()->after('notes');
        });
    }

    public function down(): void {
        Schema::table('submissions', function (Blueprint $table) {
            $table->dropColumn(['notes', 'screenshot_url']);
        });
    }
};
