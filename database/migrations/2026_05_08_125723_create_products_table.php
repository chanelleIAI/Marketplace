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
         Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');      // quelle boutique
            $table->foreignId('category_id')->constrained()->onDelete('cascade');  // quelle catégorie
            $table->string('name');                                                 // nom du produit
            $table->string('slug')->unique();                                       // version URL
            $table->text('description')->nullable();                               // description
            $table->decimal('price', 10, 0);                                       // prix en FCFA
            $table->integer('stock')->default(0);                                  // quantité disponible
            $table->string('main_image')->nullable();                              // image principale
            $table->enum('delivery_type', ['delivery', 'pickup', 'both'])
                  ->default('both');                                               // mode de remise
            $table->string('pickup_city')->nullable();                             // ville si main propre
            $table->string('pickup_quartier')->nullable();                         // quartier si main propre
            $table->decimal('delivery_price', 10, 0)->default(0);                 // frais de livraison
            $table->boolean('is_active')->default(true);                          // visible ou masqué
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
