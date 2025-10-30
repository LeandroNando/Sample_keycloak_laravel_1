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
        Schema::create('users', function (Blueprint $table) {
            // ID interno do Laravel
            $table->id();

            // Identificador único do Keycloak
            $table->uuid('sub')->unique();

            // Dados básicos
            $table->string('name')->nullable();
            $table->string('email')->unique();
            $table->boolean('email_verified')->default(false);

            // Atributos extras do Keycloak
            $table->string('preferred_username')->nullable();
            $table->string('given_name')->nullable();
            $table->string('family_name')->nullable();

            // Laravel Auth (opcional se você não usar login por senha local)
            $table->string('password')->nullable();
            $table->rememberToken();

            // Controla data de criação/atualização
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
