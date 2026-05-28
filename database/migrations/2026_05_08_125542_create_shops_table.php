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
        Schema::create('shops', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // le propriétaire
            $table->string('name');                                            // nom de la boutique
            $table->text('description')->nullable();                          // description de la boutique
            $table->string('logo')->nullable();                               // photo/logo de la boutique
            $table->string('city');                                           // ville
            $table->string('quartier');                                       // quartier
            $table->string('phone')->nullable();                              // téléphone de contact
            $table->boolean('is_active')->default(true);                     // boutique active ou suspendue
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shops');
    }
};
