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
        Schema::create('submissions', function (Blueprint $table) {
            $table->id();

            // Relasi ke tabel users
            $table->foreignId('user_id')
                ->constrained()
                ->onDelete('cascade'); // Jika user dihapus, submission ikut terhapus

            // Relasi ke tabel quotes (tema/novel yang dijawab)
            $table->foreignId('quote_id')
                ->constrained()
                ->onDelete('cascade');

            // Jawaban murid
            $table->text('answer_text');

            // Poin yang diberikan (langsung atau setelah review)
            $table->unsignedSmallInteger('points_awarded')->default(0);

            // Apakah sudah direview admin (true = sudah dinilai)
            $table->boolean('is_reviewed')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('submissions');
    }
};
