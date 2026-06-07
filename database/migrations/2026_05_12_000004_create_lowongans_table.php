<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('judul');
            $table->string('perusahaan');
            $table->string('logo')->nullable();
            $table->string('lokasi');
            $table->enum('tipe', ['Magang', 'Part-time', 'Full-time', 'Remote']);
            $table->string('prodi')->nullable();
            $table->text('deskripsi');
            $table->text('persyaratan')->nullable();
            $table->string('link_daftar')->nullable();
            $table->date('deadline')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }
    public function down(): void {
        Schema::dropIfExists('lowongans');
    }
};
