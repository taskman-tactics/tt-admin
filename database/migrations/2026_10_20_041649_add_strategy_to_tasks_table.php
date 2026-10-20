<?php

use App\Enums\TaskStrategy;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('tasks', function (Blueprint $table) {
            $table->enum('strategy', TaskStrategy::cases())
                ->default(TaskStrategy::Regular)
                ->after('attack_roll');
        });
    }

    public function down(): void {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn('strategy');
        });
    }
};
