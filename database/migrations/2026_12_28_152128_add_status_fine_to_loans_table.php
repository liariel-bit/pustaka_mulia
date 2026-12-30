<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('loans', 'status')) {
            Schema::table('loans', function (Blueprint $table) {
                $table->string('status')->default('dipinjam');
            });
        }

        if (! Schema::hasColumn('loans', 'fine')) {
            Schema::table('loans', function (Blueprint $table) {
                $table->unsignedInteger('fine')->default(0);
            });
        }
    }

    public function down(): void
    {
        // sengaja dikosongkan supaya data lama tidak terhapus
    }
};