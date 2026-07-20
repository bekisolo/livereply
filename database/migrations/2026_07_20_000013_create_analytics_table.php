<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analytics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->foreignId('campaign_id')->nullable()->constrained()->nullOnDelete();
            $table->date('date');
            $table->unsignedInteger('comments_scanned')->default(0);
            $table->unsignedInteger('replies_sent')->default(0);
            $table->unsignedInteger('unique_commenters')->default(0);
            $table->decimal('avg_sentiment', 5, 2)->nullable();
            $table->decimal('avg_intent_score', 5, 2)->nullable();
            $table->json('top_languages')->nullable();
            $table->json('top_keywords')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analytics');
    }
};
