<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('teams', function (Blueprint $table) {
            $table->unsignedInteger('troops')->default(0)->after('points');
            $table->string('discord_section_id')->nullable()->after('discord_role_id');
            $table->string('tasker_submissions_discord_channel_id')->nullable()->after('discord_section_id');
        });
    }

    public function down(): void {
        Schema::table('teams', function (Blueprint $table) {
            $table->dropColumn([
                'troops',
                'discord_section_id',
                'tasker_submissions_discord_channel_id',
            ]);
        });
    }
};
