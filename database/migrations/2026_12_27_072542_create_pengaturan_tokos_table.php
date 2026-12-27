<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturan_tokos', function (Blueprint $table) {
            $table->id();
            $table->string('nama_toko')->default('Tokosaya');
            $table->text('alamat')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->string('email')->nullable();
            $table->decimal('lintang', 10, 7)->default(-8.6566);
            $table->decimal('bujur', 10, 7)->default(115.2163);
            $table->unsignedTinyInteger('zoom')->default(16);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturan_tokos');
    }
};
