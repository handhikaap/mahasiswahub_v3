<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim')->nullable();
            $table->string('prodi')->nullable();
            $table->string('angkatan')->nullable();
            $table->string('status')->nullable()->default('Aktif'); // Aktif, Magang, Bekerja, Alumni
            $table->string('tempat_magang')->nullable();
            $table->string('linkedin')->nullable();
            $table->string('github')->nullable();
            $table->string('phone')->nullable();
            $table->text('bio')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nim','prodi','angkatan','status','tempat_magang','linkedin','github','phone','bio']);
        });
    }
};
