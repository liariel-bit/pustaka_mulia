<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ubah dari ENUM ke teks biasa supaya bisa menyimpan
        // diajukan, dipinjam, dikembalikan, dan ditolak
        Schema::table('loans', function (Blueprint $table) {
            $table->string('status', 20)->default('dipinjam')->change();
        });
    }

    public function down(): void
    {
        // sengaja dikosongkan supaya data status tidak terpotong
    }
};