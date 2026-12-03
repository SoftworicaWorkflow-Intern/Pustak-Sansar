<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone', 30)->nullable()->after('email');
            $table->string('preferred_locale', 5)->default('ne')->after('phone');
            $table->string('preferred_numerals', 5)->default('ne')->after('preferred_locale');
            $table->string('avatar')->nullable()->after('preferred_numerals');
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['phone', 'preferred_locale', 'preferred_numerals', 'avatar', 'deleted_at']);
        });
    }
};
