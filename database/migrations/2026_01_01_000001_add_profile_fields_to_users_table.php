<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 30)->unique()->after('name');
            $table->string('role', 20)->default('reader')->after('password');
            $table->text('bio')->nullable()->after('role');
            $table->string('avatar_path')->nullable()->after('bio');
            $table->boolean('is_active')->default(true)->after('avatar_path');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['username']);
            $table->dropColumn(['username', 'role', 'bio', 'avatar_path', 'is_active', 'deleted_at']);
        });
    }
};
