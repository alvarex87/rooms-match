<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('inquilino')->after('password');
            $table->foreignId('sector_id')
                ->nullable()
                ->after('role')
                ->constrained('sectors')
                ->nullOnDelete();
            $table->string('city')->nullable()->after('sector_id');
            $table->text('bio')->nullable()->after('city');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['sector_id']);
            $table->dropColumn(['role', 'sector_id', 'city', 'bio']);
        });
    }
};