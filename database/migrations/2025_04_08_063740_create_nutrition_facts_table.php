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
        Schema::create('nutrition_facts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('recipe_id')->unique()->constrained()->onDelete('cascade');
            $table->decimal('calories', 6, 2)->nullable();
            $table->decimal('fat', 6, 2)->nullable();
            $table->decimal('sodium', 6, 2)->nullable();
            $table->decimal('carbohydrates', 6, 2)->nullable();
            $table->decimal('fiber', 6, 2)->nullable();
            $table->decimal('protein', 6, 2)->nullable();
            $table->timestamps();
        });
        
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nutrition_facts');
    }
};
