<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder
{
    public function run()
    {
        // FREE FIRE
        Game::create([
            'code' => 'GARENA_FREEFIRE',
            'title' => 'Free Fire',
            'category' => 'game',
            'description' => 'Top up diamond Free Fire',
            'image' => 'uploads/games/freefire.jpg',
            'denominations' => [
                ["id" => "50", "price" => 20000],
                ["id" => "105", "price" => 50000],
                ["id" => "210", "price" => 90000],
            ],
        ]);

        // MOBILE LEGENDS
        Game::create([
            'code' => 'MOBILE_LEGENDS',
            'title' => 'Mobile Legends',
            'category' => 'game',
            'description' => 'Top up diamond MLBB',
            'image' => 'uploads/games/mobilelegends.jpg',
            'denominations' => [
                ["id" => "50", "price" => 12000],
                ["id" => "86",  "price" => 20000],
                ["id" => "172", "price" => 40000],
            ],
        ]);

        // PUBG MOBILE
        Game::create([
            'code' => 'PUBG_MOBILE',
            'title' => 'PUBG Mobile',
            'category' => 'game',
            'description' => 'Top up UC PUBG Mobile',
            'image' => 'uploads/games/pubg.jpg',
            'denominations' => [
                ["id" => "60", "price" => 15000],
                ["id" => "300", "price" => 70000],
                ["id" => "600", "price" => 130000],
            ],
        ]);

        // HONOR OF KINGS
        Game::create([
            'code' => 'HONOR_OF_KINGS',
            'title' => 'Honor of Kings',
            'category' => 'game',
            'description' => 'Top up Starstones Honor of Kings',
            'image' => 'uploads/games/honourofkings.jpg',
            'denominations' => [
                ["id" => "50", "price" => 18000],
                ["id" => "100", "price" => 35000],
                ["id" => "200", "price" => 65000],
            ],
        ]);

        // STEAM WALLET
        Game::create([
            'code' => 'STEAM_WALLET',
            'title' => 'Steam Wallet',
            'category' => 'ewallet',
            'description' => 'Top up Steam Wallet untuk pembelian game',
            'image' => 'uploads/games/steam.jpg',
            'denominations' => [
                ["id" => "50000", "price" => 50000],
                ["id" => "100000", "price" => 100000],
                ["id" => "200000", "price" => 200000],
            ],
        ]);

        // GOOGLE PLAY
        Game::create([
            'code' => 'GOOGLE_PLAY',
            'title' => 'Google Play',
            'category' => 'ewallet',
            'description' => 'Top up Google Play untuk aplikasi dan game',
            'image' => 'uploads/games/googleplay.jpg',
            'denominations' => [
                ["id" => "50000", "price" => 50000],
                ["id" => "100000", "price" => 100000],
                ["id" => "200000", "price" => 200000],
            ],
        ]);
    }
}
