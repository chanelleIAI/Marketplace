<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');    // qui a laissé l'avis
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // sur quel produit
            $table->foreignId('order_id')->constrained()->onDelete('cascade');   // suite à quelle commande
            $table->tinyInteger('rating');                                        // note de 1 à 5
            $table->text('comment')->nullable();                                  // commentaire optionnel
            $table->timestamps();

            $table->unique(['user_id', 'product_id', 'order_id']); // un seul avis par achat
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};