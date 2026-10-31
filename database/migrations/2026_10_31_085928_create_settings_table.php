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
            $table->string('school_name')->default('SMA Negeri 3 Balikpapan');
            $table->string('period')->default('2026/2027');
            $table->string('logo_path')->nullable();
            $table->string('default_token')->default('Siswa123');
            $table->timestamp('voting_start')->nullable();
            $table->timestamp('voting_end')->nullable();
            $table->enum('timezone', ['WIB', 'WITA', 'WIT'])->default('WITA');
            $table->string('reset_password')->default('admin123');
            $table->timestamps();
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
