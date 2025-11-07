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
        // ... di dalam method up()
Schema::create('questions', function (Blueprint $table) {
    $table->id();
    $table->foreignId('quote_id')->constrained()->onDelete('cascade');
    // Pertanyaan yang menanyakan pemahaman murid
    $table->text('question_text'); 
    $table->unsignedSmallInteger('points_value')->default(10); // Poin yang didapat
    $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
