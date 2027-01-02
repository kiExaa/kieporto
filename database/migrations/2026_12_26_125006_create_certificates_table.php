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
        Schema::create('certificates', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('issuer', 150)->nullable();
            $table->string('issue_date', 20)->nullable();
            $table->string('certificate_number', 100)->nullable();
            $table->string('file_path');
            $table->string('thumbnail_path')->nullable();
            $table->boolean('featured')->default(false);
            $table->string('status', 20)->default('published');
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};
