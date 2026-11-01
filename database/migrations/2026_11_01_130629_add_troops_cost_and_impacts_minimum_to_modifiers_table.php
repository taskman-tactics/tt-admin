<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('modifiers', function (Blueprint $table) {
            $table->unsignedInteger('troops_cost')->default(0)->after('additional_roll');
            $table->boolean('impacts_minimum')->default(false)->after('troops_cost');
        });
    }

    public function down(): void {
        Schema::table('modifiers', function (Blueprint $table) {
            $table->dropColumn(['troops_cost', 'impacts_minimum']);
        });
    }
};
