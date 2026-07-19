<?php
// database/migrations/xxxx_xx_xx_xxxxxx_create_surat_ttd_table.php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_ttds', function (Blueprint $table) {
            $table->id();

            // Relasi ke pengajuan
            $table->foreignId('pengajuan_id')
                ->constrained('pengajuan_permohonans')
                ->onDelete('cascade');

            // Data penandatangan
            $table->string('nama_penandatangan');
            $table->integer('urutan')->default(1); // urutan tanda tangan
            $table->text('ttd_data'); // base64 image

            // Metadata
            $table->timestamp('ttd_date');

            // User yang melakukan penandatanganan
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')
                ->references('id_user')
                ->on('users')
                ->onDelete('cascade');
            $table->timestamps();

            // Index untuk optimasi query
            $table->index('pengajuan_id');
            $table->index('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_ttds');
    }
};
