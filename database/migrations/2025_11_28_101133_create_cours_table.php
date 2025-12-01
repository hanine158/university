<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cours', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->unsignedBigInteger('prof_id');
            $table->unsignedBigInteger('salle_id')->nullable();
            $table->timestamps();

            $table->foreign('prof_id')->references('id')->on('profs')->onDelete('cascade');
            $table->foreign('salle_id')->references('id')->on('salles')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('cours', function (Blueprint $table) {
            $table->dropForeign(['prof_id']);
            $table->dropForeign(['salle_id']);
        });
        Schema::dropIfExists('cours');
    }
};
