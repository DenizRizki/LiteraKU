<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi.
     */
    public function up(): void
    {
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('admin_id')
                ->constrained('users')
                ->onDelete('cascade'); // Siapa admin yang membuat

            $table->string('title');
            $table->string('novel_source')->nullable();
            $table->text('content'); // Potongan novel/kutipan
            $table->string('image')->nullable(); // ✅ Tambahan kolom gambar

            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
