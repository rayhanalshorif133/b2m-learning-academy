<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // Admin tables sort by newest first; with ~80k users / ~360k enrollments this needs an index.
    public function up(): void
    {
        Schema::table('enrollments', fn (Blueprint $table) => $table->index('created_at'));
        Schema::table('users', fn (Blueprint $table) => $table->index('created_at'));
    }

    public function down(): void
    {
        Schema::table('enrollments', fn (Blueprint $table) => $table->dropIndex(['created_at']));
        Schema::table('users', fn (Blueprint $table) => $table->dropIndex(['created_at']));
    }
};
