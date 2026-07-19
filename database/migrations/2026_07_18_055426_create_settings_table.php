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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // contoh: 'register_enabled', 'app_logo'
            $table->text('value')->nullable(); // value bisa string atau JSON
            $table->string('group')->default('general'); // group: general, appearance, security, dll
            $table->string('type')->default('text'); // text, boolean, file, select, number
            $table->string('label')->nullable(); // label untuk tampilan
            $table->text('options')->nullable(); // untuk select option (JSON)
            $table->integer('order')->default(0); // urutan tampilan
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('key');
            $table->index('group');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
