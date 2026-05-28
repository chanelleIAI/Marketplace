<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade');    // quelle commande
            $table->foreignId('product_id')->constrained()->onDelete('cascade');  // quel produit
            $table->integer('quantity');                                           // combien d'unités
            $table->decimal('unit_price', 10, 0);                                 // prix au moment de l'achat
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
