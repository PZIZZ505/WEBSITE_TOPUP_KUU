<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up() {
        Schema::create('topups', function (Blueprint $table) {
            $table->id();
            $table->string('order_id')->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('game_id')->nullable()->constrained('games')->nullOnDelete();
            $table->string('player_id')->nullable(); // user id in the game
            $table->decimal('amount', 12, 2)->default(0);
            $table->string('currency', 10)->default('IDR');
            $table->string('status')->default('pending'); // pending, success, failed
            $table->json('meta')->nullable(); // raw response from payment/game server
            $table->timestamps();
        });
    }
    public function down() { Schema::dropIfExists('topups'); }
};