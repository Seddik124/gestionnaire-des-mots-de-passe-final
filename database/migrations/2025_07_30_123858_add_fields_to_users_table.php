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
        Schema::table('users', function (Blueprint $table) {
            $table->string('login')->unique()->after('id');
            $table->string('first_name')->after('login');
            $table->string('last_name')->after('first_name');
            $table->string('two_factor_secret')->nullable()->after('password');
            $table->boolean('is_2fa_enabled')->default(false)->after('two_factor_secret');
            $table->enum('role', ['user', 'admin'])->default('user')->after('is_2fa_enabled');
            $table->string('profile_picture')->nullable()->after('role');
            
            // Supprimer les colonnes par défaut de Laravel
            $table->dropColumn(['name', 'email_verified_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name')->after('id');
            $table->timestamp('email_verified_at')->nullable()->after('email');
            
            $table->dropColumn([
                'login', 'first_name', 'last_name', 'two_factor_secret',
                'is_2fa_enabled', 'role', 'profile_picture'
            ]);
        });
    }
};
