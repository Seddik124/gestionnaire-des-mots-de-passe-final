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
        Schema::create('password_shares', function (Blueprint $table) {
            $table->id();
            $table->foreignId('shared_by_user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('shared_with_user_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('application_id')->constrained('application')->onDelete('cascade');
            $table->boolean('has_expiration')->default(false);
            $table->timestamp('expires_at')->nullable();
            $table->text('message')->nullable(); // Message optionnel lors du partage
            $table->timestamps();
            
            // Index pour optimiser les requêtes
            $table->index(['shared_with_user_id', 'expires_at']);
            $table->index(['application_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('password_shares');
    }
}; 