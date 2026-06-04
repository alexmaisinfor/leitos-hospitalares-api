<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bed_occupations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('bed_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('patient_id')->unique()->constrained()->cascadeOnDelete();
            $table->timestamp('occupied_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bed_occupations');
    }
};
