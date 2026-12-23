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
        Schema::create('legal_references', function (Blueprint $table) {
            $table->id();
            $table->foreignId('legal_service_id')
                ->constrained('legal_services')
                ->cascadeOnDelete();
            $table->string('title', 220);
            $table->string('regulation_number', 120)->nullable();
            $table->integer('year')->nullable()->index();
            $table->text('summary')->nullable();
            $table->string('external_url', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('legal_references');
    }
};
