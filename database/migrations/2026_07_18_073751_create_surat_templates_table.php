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
        Schema::create('surat_templates', function (Blueprint $table) {
            $table->id();
            $table->string('jenis_surat')->unique(); // Surat Keterangan Kematian
            $table->string('nama_template'); // Nama template
            $table->longText('content'); // HTML template
            $table->text('css')->nullable(); // CSS khusus
            $table->json('variables')->nullable();
            $table->string('ttd_position')->default('right'); // left, center, right
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_templates');
    }
};
