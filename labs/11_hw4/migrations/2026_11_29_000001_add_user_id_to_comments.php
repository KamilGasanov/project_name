<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $connection = Schema::getConnection();
        if ($connection->getDriverName() === 'sqlite') {
            $connection->statement('ALTER TABLE comments ADD COLUMN user_id INTEGER REFERENCES users(id) ON DELETE SET NULL');

            return;
        }

        Schema::table('comments', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (Schema::getConnection()->getDriverName() !== 'sqlite') {
            Schema::table('comments', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        }
        Schema::table('comments', function (Blueprint $table) {
            $table->dropColumn('user_id');
        });
    }
};
