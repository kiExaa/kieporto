<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('year', 4)->nullable()->after('type');
            $table->text('technologies')->nullable()->after('features');
            $table->text('result')->nullable()->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['year', 'technologies', 'result']);
        });
    }
};