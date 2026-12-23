<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('legal_services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_category_id')
                ->constrained('legal_categories')
                ->restrictOnDelete();
            $table->foreignId('author_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('type', 20)->default('service')->index();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->text('summary');
            $table->longText('content');
            $table->string('service_type', 80)->nullable()->index();
            $table->string('availability_status', 30)->nullable()->index();
            $table->string('thumbnail_path', 255)->nullable();
            $table->string('attachment_path', 255)->nullable();
            $table->string('status', 20)->default('draft')->index();
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();

            $table->index(['type', 'status', 'published_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_services');
    }
};
