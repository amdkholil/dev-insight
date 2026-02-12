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
        Schema::create('error_occurrences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('signature_id')->constrained('error_signatures')->onDelete('cascade');
            $table->timestamp('occurred_at')->index();
            $table->string('file', 255)->nullable();
            $table->integer('line')->nullable();
            $table->text('raw_message')->nullable();
            $table->longText('stacktrace')->nullable();
            $table->string('request_url', 255)->nullable();
            $table->string('http_method', 10)->nullable();
            $table->string('user_id', 100)->nullable();
            $table->timestamp('created_at')->nullable();

            $table->index(['signature_id', 'occurred_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('error_occurrences');
    }
};
