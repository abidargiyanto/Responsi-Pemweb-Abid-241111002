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
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            // Menambahkan kolom 'title' (string, wajib)
            $table->string('title'); 
            // Menambahkan kolom 'description' (text, opsional/nullable)
            $table->text('description')->nullable(); 
            // Menambahkan kolom 'is_completed' (boolean, default false)
            $table->boolean('is_completed')->default(false); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};