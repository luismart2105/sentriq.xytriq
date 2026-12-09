<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('portfolio_categories', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100)->unique();
            $table->timestamps();
        });

        Schema::create('portfolio_works', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('portfolio_category_id')->constrained()->restrictOnDelete();
            $table->string('title', 140);
            $table->text('description');
            $table->boolean('is_published')->default(false);
            $table->timestamps();
            $table->index(['is_published', 'id']);
            $table->index(['portfolio_category_id', 'is_published', 'id']);
        });

        Schema::create('portfolio_media', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('portfolio_work_id')->constrained()->cascadeOnDelete();
            $table->string('path')->unique();
            $table->string('mime_type', 40);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('portfolio_media');
        Schema::dropIfExists('portfolio_works');
        Schema::dropIfExists('portfolio_categories');
    }
};
