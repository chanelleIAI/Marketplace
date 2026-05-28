<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // à qui appartient l'adresse
            $table->string('label')->nullable();                              // ex: "Maison", "Bureau"
            $table->string('city');                                           // ville
            $table->string('quartier');                                       // quartier
            $table->text('details')->nullable();                              // précisions : "après le carrefour..."
            $table->string('phone');                                          // téléphone pour la livraison
            $table->boolean('is_default')->default(false);                   // adresse principale ?
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('addresses');
    }
};
