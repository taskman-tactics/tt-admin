<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('teams', function (Blueprint $table) {
            $table->string('bank_screenshots_discord_channel_id')
                ->nullable()
                ->after('tasker_submissions_discord_channel_id');
        });
    }

    public function down(): void {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn('bank_screenshots_discord_channel_id');
        });
    }
};
