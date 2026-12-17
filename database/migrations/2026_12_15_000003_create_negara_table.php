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
        Schema::create('negara', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daftar_id')->constrained('daftar')->cascadeOnDelete();
            $table->string('kode', 3);
            $table->string('nama', 100);
            $table->string('ibu_kota', 100)->nullable();
            $table->string('bendera', 255)->nullable();
            $table->string('region', 50)->nullable();
            $table->unsignedBigInteger('populasi')->nullable();
            $table->string('mata_uang', 100)->nullable();
            $table->string('status', 20)->default('rencana');
            $table->text('catatan')->nullable();
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('negara');
    }
};
