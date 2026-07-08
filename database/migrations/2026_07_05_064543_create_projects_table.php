<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {

            $table->id();

            // Relasi ke workspace (SaaS multi-workspace)
            $table->foreignId('workspace_id')
                ->constrained()
                ->cascadeOnDelete()
                ->index();

            // Nama project
            $table->string('name');

            // Deskripsi project (opsional)
            $table->text('description')->nullable();

            // Status project (opsional tapi sangat berguna)
            $table->enum('status', ['active', 'archived'])
                ->default('active')
                ->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};