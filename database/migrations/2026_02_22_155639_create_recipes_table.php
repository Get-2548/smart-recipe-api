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
        Schema::create('recipes', function (Blueprint $table) {
            $table->id(); // 1
            $table->string('title'); // 2
            $table->text('description')->nullable(); // 3
            $table->string('slug')->unique(); // 4
            $table->string('image_url')->nullable(); // 5
            $table->integer('calories')->default(0); // 6
            $table->decimal('protein', 8, 2)->default(0); // 7
            $table->decimal('carbs', 8, 2)->default(0); // 8
            $table->decimal('fat', 8, 2)->default(0); // 9
            $table->integer('prep_time')->default(0); // 10
            $table->integer('cook_time')->default(0); // 11
            $table->integer('servings')->default(1); // 12
            $table->json('ingredients'); // 13
            $table->text('instructions'); // 14
            $table->string('dietary_type')->default('Normal'); // 15
            $table->boolean('is_published')->default(true); // 16
            
            // 🌟 เพิ่มบรรทัดนี้เพื่อสร้างช่องเก็บอีเมลของคนสร้างเมนูครับ
            $table->string('author_email')->nullable(); 

            $table->timestamps(); // 17, 18
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('recipes');
    }
};