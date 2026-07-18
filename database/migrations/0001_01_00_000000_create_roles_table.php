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
        Schema::create('roles', function (Blueprint $table) {
            $table->id("id_role");
            $table->string("role_name");
            $table->timestamps();
        });

        \App\Models\Role::create([
            "role_name" => "admin"
        ]);
        \App\Models\Role::create([
            "role_name" => "staff"
        ]);
        \App\Models\Role::create([
            "role_name" => "masyarakat"
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('roles');
    }
};
