<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('learning_sessions', function (Blueprint $table) {
            $table->text('media_url')->nullable()->change();
            $table->text('media_alt_text')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('learning_sessions', function (Blueprint $table) {
            $table->string('media_url')->nullable()->change();
            $table->string('media_alt_text')->nullable()->change();
        });
    }
};
