<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_id')->constrained()->onDelete('cascade'); // quelle commande
            $table->decimal('amount', 10, 0);                                  // montant payé
            $table->enum('method', ['mobile_money', 'cash']);                  // comment c'est payé
            $table->enum('status', ['pending', 'completed', 'failed'])
                  ->default('pending');                                        // état du paiement
            $table->string('transaction_id')->nullable();                      // référence Mobile Money
            $table->string('phone')->nullable();                               // numéro Mobile Money
            $table->timestamp('paid_at')->nullable();                          // quand le paiement a été fait
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};