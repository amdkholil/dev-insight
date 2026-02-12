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
        Schema::create('error_signatures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects')->onDelete('cascade');
            $table->foreignId('environment_id')->constrained('environments')->onDelete('cascade');
            $table->string('fingerprint_hash', 64)->index();
            $table->string('exception_class', 150)->index();
            $table->text('normalized_message');
            $table->string('example_file', 255)->nullable();
            $table->integer('example_line')->nullable();
            $table->longText('example_stacktrace')->nullable();
            $table->timestamp('first_seen_at')->index();
            $table->timestamp('last_seen_at')->index();
            $table->unsignedBigInteger('total_occurrences')->default(0);
            $table->string('status', 30)->default('new')->index();
            $table->timestamps();

            $table->unique(['project_id', 'environment_id', 'fingerprint_hash'], 'error_signatures_unique_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('error_signatures');
    }
};
