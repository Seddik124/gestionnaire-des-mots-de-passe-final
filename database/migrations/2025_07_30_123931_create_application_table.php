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
        Schema::create('application', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['server', 'website', 'application']);
            $table->string('nom');
            $table->string('identifiant')->nullable();
            $table->text('mot_de_passe');
            $table->string('ip')->nullable();
            $table->string('port')->nullable();
            $table->enum('environnement', ['prod', 'dev', 'test'])->nullable();
            $table->string('url')->nullable();
            $table->string('cms')->nullable();
            $table->string('hebergeur')->nullable();
            $table->string('type_detail')->nullable();
            $table->string('categorie');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application');
    }
};
