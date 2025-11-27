<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Game;

class EwalletGameSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ewalletGames = [
            [
                'title' => 'FREE FIRE',
                'code' => 'ewallet-freefire',
                'category' => 'ewallet',
                'image' => 'uploads/games/freefire.jpg',
                'description' => 'Top up E-Wallet Epic Games untuk Free Fire. Proses cepat dan aman!',
                'denominations' => [
                    ['amount' => 50000, 'currency' => 'IDR', 'bonus' => '50 Diamonds'],
                    ['amount' => 100000, 'currency' => 'IDR', 'bonus' => '100 Diamonds'],
                    ['amount' => 200000, 'currency' => 'IDR', 'bonus' => '210 Diamonds'],
                    ['amount' => 500000, 'currency' => 'IDR', 'bonus' => '530 Diamonds'],
                ]
            ],
            [
                'title' => 'MOBILE LEGENDS',
                'code' => 'ewallet-mlbb',
                'category' => 'ewallet',
                'image' => 'uploads/games/ml.jpg',
                'description' => 'Top up E-Wallet Epic Games untuk Mobile Legends. Mudah dan terpercaya!',
                'denominations' => [
                    ['amount' => 50000, 'currency' => 'IDR', 'bonus' => '86 Diamonds'],
                    ['amount' => 100000, 'currency' => 'IDR', 'bonus' => '172 Diamonds'],
                    ['amount' => 200000, 'currency' => 'IDR', 'bonus' => '344 Diamonds'],
                    ['amount' => 500000, 'currency' => 'IDR', 'bonus' => '875 Diamonds'],
                ]
            ],
            [
                'title' => 'PUBG MOBILE',
                'code' => 'ewallet-pubgm',
                'category' => 'ewallet',
                'image' => 'uploads/games/pubg.jpg',
                'description' => 'Top up E-Wallet Epic Games untuk PUBG Mobile. Instant dan aman!',
                'denominations' => [
                    ['amount' => 50000, 'currency' => 'IDR', 'bonus' => '60 UC'],
                    ['amount' => 100000, 'currency' => 'IDR', 'bonus' => '125 UC'],
                    ['amount' => 200000, 'currency' => 'IDR', 'bonus' => '250 UC'],
                    ['amount' => 500000, 'currency' => 'IDR', 'bonus' => '660 UC'],
                ]
            ],
            [
                'title' => 'HONOR OF KINGS',
                'code' => 'ewallet-hok',
                'category' => 'ewallet',
                'image' => 'uploads/games/hok.jpg',
                'description' => 'Top up E-Wallet Epic Games untuk Honor of Kings. Proses tercepat!',
                'denominations' => [
                    ['amount' => 50000, 'currency' => 'IDR', 'bonus' => '90 Tokens'],
                    ['amount' => 100000, 'currency' => 'IDR', 'bonus' => '180 Tokens'],
                    ['amount' => 200000, 'currency' => 'IDR', 'bonus' => '360 Tokens'],
                    ['amount' => 500000, 'currency' => 'IDR', 'bonus' => '950 Tokens'],
                ]
            ],
        ];

        foreach ($ewalletGames as $game) {
            Game::create($game);
        }
    }
}
