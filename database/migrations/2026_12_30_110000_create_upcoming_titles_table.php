<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('upcoming_titles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('author');
            $table->text('description')->nullable();
            $table->string('cover')->nullable();
            $table->date('expected_date')->nullable();
            $table->timestamps();
        });

        // anggota yang minta diingatkan
        Schema::create('upcoming_title_user', function (Blueprint $table) {
            $table->foreignId('upcoming_title_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->primary(['upcoming_title_id', 'user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('upcoming_title_user');
        Schema::dropIfExists('upcoming_titles');
    }
};
