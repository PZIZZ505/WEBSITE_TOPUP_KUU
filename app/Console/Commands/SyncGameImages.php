<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Game;

class SyncGameImages extends Command
{
    protected $signature = 'game:sync-images {--dry : Do not save changes, just show matches}';
    protected $description = 'Scan public/uploads/games and try to match files to Game records, updating Game.image when matched.';

    public function handle()
    {
        $this->info('Scanning public/uploads/games for images...');
        $dir = public_path('uploads/games');
        if (!is_dir($dir)) {
            $this->error("Directory not found: {$dir}");
            return 1;
        }

        $files = array_values(array_filter(scandir($dir), function($f){
            return !in_array($f, ['.','..']);
        }));

        $this->info('Found ' . count($files) . ' files.');

        $games = Game::all();
        $updated = 0;

        // alias map: substring => game code to prefer when filename contains substring
        $aliasMap = [
            'ml' => 'MOBILE_LEGENDS',
            'mobilelegends' => 'MOBILE_LEGENDS',
            'pubg' => 'PUBG_MOBILE',
            'freefire' => 'GARENA_FREEFIRE',
            'honor' => 'HONOR_OF_KINGS',
            'steam' => 'STEAM_WALLET',
            'google' => 'GOOGLE_PLAY',
            'amazon' => 'AMAZON_VOUCHER',
        ];

        foreach ($games as $game) {
            $candidates = [];
            $title = $game->title ?? '';
            $code = $game->code ?? '';
            $id = $game->id;

            // generate variants
            $variants = [];
            if ($title) {
                $variants[] = preg_replace('/[^a-z0-9]+/i','-', strtolower($title));
                $variants[] = preg_replace('/[^a-z0-9]+/i','', strtolower($title));
            }
            if ($code) {
                $variants[] = strtolower(str_replace(['_'], ['-'], $code));
                $variants[] = strtolower(str_replace(['_'], [''], $code));
            }
            $variants[] = (string)$id;

            foreach ($files as $f) {
                // normalize filename: lowercase and remove non-alphanumeric to improve matching
                $name = preg_replace('/[^a-z0-9]+/i','', strtolower(pathinfo($f, PATHINFO_FILENAME)));
                foreach ($variants as $v) {
                    if (!$v) continue;
                    $normV = preg_replace('/[^a-z0-9]+/i','', strtolower($v));
                    if (strpos($name, $normV) !== false || strpos($normV, $name) !== false) {
                        $candidates[] = $f;
                    }
                }
            }

            $candidates = array_unique($candidates);
            if (count($candidates) === 1) {
                $chosen = $candidates[0];
                $newPath = 'uploads/games/' . $chosen;
                if (($game->image ?? '') !== $newPath) {
                    $this->line("Match: Game[{$game->id}] {$game->title} -> {$chosen}");
                    if (! $this->option('dry')) {
                        $game->image = $newPath;
                        $game->save();
                        $updated++;
                    }
                }
            } elseif (count($candidates) > 1) {
                $this->line("Multiple matches for Game[{$game->id}] {$game->title}: " . implode(', ', $candidates));
            } else {
                // try alias-based heuristic: check files for alias substrings
                $found = false;
                foreach ($files as $f) {
                    $norm = preg_replace('/[^a-z0-9]+/i','', strtolower(pathinfo($f, PATHINFO_FILENAME)));
                    foreach ($aliasMap as $substr => $code) {
                        if (strpos($norm, $substr) !== false && strtoupper($game->code) === $code) {
                            $newPath = 'uploads/games/' . $f;
                            $this->line("Alias match: Game[{$game->id}] {$game->title} -> {$f}");
                            if (! $this->option('dry')) {
                                $game->image = $newPath;
                                $game->save();
                                $updated++;
                            }
                            $found = true;
                            break 2;
                        }
                    }
                }
                if (! $found) {
                    $this->line("No match for Game[{$game->id}] {$game->title}");
                }
            }
        }

        $this->info("Done. Updated: {$updated}");
        return 0;
    }
}
