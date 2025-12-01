<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('emplois', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('salle_id');
            $table->string('matiere');
            $table->time('heure_debut');
            $table->time('heure_fin');
            $table->timestamps();

            $table->foreign('salle_id')->references('id')->on('salles')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emplois');
    }
};
