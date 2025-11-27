<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('topups', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('game_id')->constrained()->onDelete('cascade');
            $table->string('player_id');
            $table->decimal('amount', 12, 2);             // Jumlah topup
            $table->decimal('nominal', 12, 2)->nullable(); // Nominal untuk checkout
            $table->string('metode')->nullable();         // Metode untuk checkout display
            $table->string('payment_method')->nullable(); // Metode pembayaran sebenarnya
            $table->string('currency', 10)->default('IDR');
            $table->string('status')->default('pending');
            $table->json('meta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('topups');
    }
};
