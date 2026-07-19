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
        Schema::create('pengajuan_permohonans', function (Blueprint $table) {
            $table->id();

            $table->string('nama');
            $table->string('telepon');
            $table->string('ktp'); // path file
            $table->integer('jenis_surat_id');
            $table->integer('pengaju_id');
            $table->text('detail_permohonan');

            $table->enum('status', ['diajukan', 'divalidasi', 'disetujui', 'ditolak'])
                ->default('diajukan');
            $table->json('additional_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuan_permohonans');
    }
};
