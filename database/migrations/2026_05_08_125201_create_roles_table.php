<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();                          // identifiant unique auto
            $table->string('name')->unique();      // nom du rôle : admin, vendor, buyer
            $table->string('label');               // libellé lisible : Administrateur, Vendeur, Acheteur
            $table->timestamps();                  // created_at et updated_at automatiques
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};