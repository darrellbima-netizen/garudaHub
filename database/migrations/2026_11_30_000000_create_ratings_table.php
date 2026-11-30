<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bid_id')->unique()->constrained('bids')->cascadeOnDelete();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('developer_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('score');
            $table->string('comment', 1000)->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index('developer_id', 'idx_ratings_developer');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
