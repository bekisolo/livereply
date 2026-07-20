<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('comments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('campaign_id')->constrained()->cascadeOnDelete();
            $table->foreignId('platform_connection_id')->constrained()->cascadeOnDelete();
            $table->string('external_id');
            $table->string('author_name');
            $table->string('author_id');
            $table->string('author_avatar')->nullable();
            $table->text('content');
            $table->string('sentiment')->nullable(); // positive, negative, neutral
            $table->unsignedTinyInteger('intent_score')->nullable(); // 0-100
            $table->string('language')->nullable();
            $table->boolean('is_replied')->default(false);
            $table->timestamp('replied_at')->nullable();
            $table->json('raw_data')->nullable();
            $table->timestamps();

            $table->unique(['campaign_id', 'external_id']);
            $table->index('campaign_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
