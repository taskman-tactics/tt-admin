<?php

use App\Enums\PlayerRank;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('players', function (Blueprint $table) {
            $table->enum('rank', PlayerRank::cases())->after('type');
        });
    }

    public function down(): void {
        Schema::table('players', function (Blueprint $table) {
            $table->dropColumn('rank');
        });
    }
};
