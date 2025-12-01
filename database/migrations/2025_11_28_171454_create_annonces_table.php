<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('annonces', function (Blueprint $table) {
            $table->id();
            $table->string('titre');         // titre de l'annonce
            $table->unsignedBigInteger('salle_id');  // salle associée
            $table->time('heure');           // heure de l'annonce
            $table->timestamps();

            $table->foreign('salle_id')->references('id')->on('salles')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('annonces');
    }
};
