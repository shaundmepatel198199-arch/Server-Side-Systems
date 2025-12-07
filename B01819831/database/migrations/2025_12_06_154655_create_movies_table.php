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
        Schema::create('movies', function (Blueprint $table) {
            $table->id();
            $table->string('title', 255)->unique(); 
            $table->integer('release_year')->nullable();
            $table->text('summary')->nullable();
    
            $table->string('poster_path', 255)->nullable(); 
            
            $table->foreignId('director_id')
                  ->nullable() 
                  ->constrained() 
                  ->onDelete('set null'); 
    
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movies');
    }
};
