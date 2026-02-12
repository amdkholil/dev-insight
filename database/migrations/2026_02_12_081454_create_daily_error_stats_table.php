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
        Schema::create('daily_error_stats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('signature_id')->constrained('error_signatures')->onDelete('cascade');
            $table->date('date')->index();
            $table->unsignedInteger('total')->default(0);
            $table->timestamps();

            $table->unique(['signature_id', 'date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_error_stats');
    }
};
