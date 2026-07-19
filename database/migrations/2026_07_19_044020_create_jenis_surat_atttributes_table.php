// database/migrations/2024_01_01_000002_create_jenis_surat_attributes_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jenis_surat_attributes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_surat_id')->constrained('jenis_surats')->onDelete('cascade');
            $table->string('key', 50);
            $table->string('label', 100);
            $table->enum('type', [
                'text', 'textarea', 'number', 'date', 'datetime',
                'time', 'email', 'phone', 'url', 'select',
                'checkbox', 'radio', 'file', 'image', 'color'
            ])->default('text');
            $table->boolean('is_required')->default(false);
            $table->json('options')->nullable(); // Untuk select, checkbox, radio
            $table->string('default_value')->nullable();
            $table->string('placeholder')->nullable();
            $table->text('help_text')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_show_in_table')->default(true);
            $table->boolean('is_show_in_form')->default(true);
            $table->boolean('is_show_in_surat')->default(true);
            $table->timestamps();

            // Unique key per jenis surat
            $table->unique(['jenis_surat_id', 'key']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jenis_surat_attributes');
    }
};
