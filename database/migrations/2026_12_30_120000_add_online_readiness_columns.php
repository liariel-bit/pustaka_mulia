<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('nim', 20)->nullable();
            $table->string('prodi', 100)->nullable();
            $table->boolean('must_change_password')->default(false);
        });

        Schema::table('loans', function (Blueprint $table) {
            // batas mengambil buku setelah disetujui
            $table->date('pickup_deadline')->nullable();
            // biaya ganti buku hilang/rusak, sudah termasuk di kolom fine
            $table->unsignedInteger('replacement_fee')->default(0);
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['nim', 'prodi', 'must_change_password']));
        Schema::table('loans', fn (Blueprint $table) => $table->dropColumn(['pickup_deadline', 'replacement_fee']));
    }
};
