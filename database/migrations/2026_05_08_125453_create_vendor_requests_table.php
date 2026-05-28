<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');  // qui demande
            $table->string('shop_name');                                        // nom de la boutique souhaitée
            $table->string('city');                                             // ville du vendeur
            $table->string('quartier');                                         // quartier du vendeur
            $table->string('cni_recto');                                        // photo recto de la CNI
            $table->string('cni_verso');                                        // photo verso de la CNI
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');                                         // état de la demande
            $table->text('admin_note')->nullable();                             // motif de rejet par l'admin
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->onDelete('set null');                 // quel admin a traité
            $table->timestamp('reviewed_at')->nullable();                       // quand c'était traité
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_requests');
    }
};