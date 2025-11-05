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
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('activity_type'); // login, logout, create, update, delete, view
            $table->string('activity_name'); // nama aktivitas seperti "Login", "Create Member", "Update Transaksi"
            $table->text('description')->nullable(); // deskripsi detail aktivitas
            $table->string('model_type')->nullable(); // model yang diakses (Member, Transaksi, dll)
            $table->unsignedBigInteger('model_id')->nullable(); // ID dari model yang diakses
            $table->json('old_values')->nullable(); // nilai sebelum perubahan
            $table->json('new_values')->nullable(); // nilai setelah perubahan
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('url')->nullable(); // URL yang diakses
            $table->string('method', 10)->nullable(); // HTTP method (GET, POST, PUT, DELETE)
            $table->timestamps();
            
            $table->index(['user_id', 'created_at']);
            $table->index(['activity_type']);
            $table->index(['model_type', 'model_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};
