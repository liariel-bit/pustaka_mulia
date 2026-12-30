<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('author')->nullable();
            $table->text('reason')->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->timestamps();
        });

        Schema::table('books', function (Blueprint $table) {
            $table->boolean('is_featured')->default(false);
            $table->string('featured_note', 300)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_requests');
        Schema::table('books', fn (Blueprint $table) => $table->dropColumn(['is_featured', 'featured_note']));
    }
};
