<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('memoires', function (Blueprint $table) {
            $table->enum('type_soutenance', ['solo', 'binome'])->default('solo')->after('statut');
        });
    }

    public function down(): void {
        Schema::table('memoires', function (Blueprint $table) {
            $table->dropColumn('type_soutenance');
        });
    }
};
