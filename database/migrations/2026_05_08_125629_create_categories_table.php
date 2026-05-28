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
         Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');                                              // nom de la catégorie
            $table->string('slug')->unique();                                    // version URL : "electronique", "vetements"
            $table->text('description')->nullable();                             // description optionnelle
            $table->string('image')->nullable();                                 // image de la catégorie
            $table->foreignId('parent_id')->nullable()
                  ->constrained('categories')->onDelete('set null');             // sous-catégorie
            $table->boolean('is_active')->default(true);                        // visible ou cachée
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
