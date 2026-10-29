<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('activities', function (Blueprint $table) {
            $table->float('kph')->default(0)->change();
        });
    }

    public function down(): void {
        Schema::table('activities', function (Blueprint $table) {
            $table->unsignedInteger('kph')->default(0)->change();
        });
    }
};
