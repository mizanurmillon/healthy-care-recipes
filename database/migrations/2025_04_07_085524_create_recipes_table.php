<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('recipe_library_id')->constrained('recipe_libraries')->onDelete('cascade');
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            $table->string('recipe_name');
            $table->string('recipe_image')->nullable();
            $table->string('recipe_video')->nullable();
            $table->integer('serving_number')->nullable();
            $table->integer('preparation_time')->nullable(); 
            $table->integer('cooking_time')->nullable();    
            $table->enum('age_group', ['teen', 'adult','middle','senior'])->default('adult');
            $table->integer('views')->default(0);
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->text('nutrition_info')->nullable();
            $table->string('resource_link')->nullable();
            $table->timestamps();
        });   
    }


    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};
