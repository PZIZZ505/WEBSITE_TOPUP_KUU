<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class UpdateGameCategoriesSeeder extends Seeder
{
    public function run()
    {
        // Update Steam Wallet category
        Game::where('code', 'STEAM_WALLET')
            ->update(['category' => 'ewallet']);

        // Update Google Play category
        Game::where('code', 'GOOGLE_PLAY')
            ->update(['category' => 'ewallet']);
    }
}
