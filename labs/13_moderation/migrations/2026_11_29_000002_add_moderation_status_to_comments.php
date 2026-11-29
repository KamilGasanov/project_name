<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->string('moderation_status', 10)->default('pending')->index();
        });
    }

    public function down(): void
    {
        Schema::table('comments', function (Blueprint $table) {
            $table->dropIndex(['moderation_status']);
        });
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('moderation_status');
        });
    }
};
