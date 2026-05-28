<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');       // qui a commandé
            $table->foreignId('shop_id')->constrained()->onDelete('cascade');       // chez quel vendeur
            $table->string('reference')->unique();                                   // numéro de commande ex: CMD-2024-0001
            $table->decimal('total_price', 10, 0);                                  // montant total en FCFA
            $table->enum('status', [
                'pending',      // en attente
                'confirmed',    // confirmée par le vendeur
                'shipped',      // expédiée
                'delivered',    // livrée
                'picked_up',    // récupérée en main propre
                'cancelled'     // annulée
            ])->default('pending');
            $table->enum('fulfillment_type', ['delivery', 'pickup']);               // livraison ou main propre
            $table->foreignId('address_id')->nullable()
                  ->constrained()->onDelete('set null');                            // adresse si livraison
            $table->enum('payment_method', ['mobile_money', 'cash'])
                  ->default('cash');                                                // mode de paiement
            $table->text('note')->nullable();                                       // note de l'acheteur
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};