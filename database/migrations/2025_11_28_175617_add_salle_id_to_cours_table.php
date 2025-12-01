<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('cours', function (Blueprint $table) {
        if (!Schema::hasColumn('cours', 'salle_id')) {
            $table->unsignedBigInteger('salle_id')->after('prof_id')->nullable();
            $table->foreign('salle_id')->references('id')->on('salles')->onDelete('set null');
        }
    });
}

public function down(): void
{
    Schema::table('cours', function (Blueprint $table) {
        if (Schema::hasColumn('cours', 'salle_id')) {
            $table->dropForeign(['salle_id']);
            $table->dropColumn('salle_id');
        }
    });
}

};
