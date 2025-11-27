<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;

class ImageSyncController extends Controller
{
    // Run via web (admin only) to sync game.image from files in public/uploads/games
    public function sync(Request $r)
    {
        $dir = public_path('uploads/games');
        if (!is_dir($dir)) {
            return response()->json(['error' => 'uploads/games folder not found'], 404);
        }

        $files = array_values(array_filter(scandir($dir), function($f){ return !in_array($f, ['.','..']); }));

        $games = Game::all();
        $report = [];
        $updated = 0;

        foreach ($games as $game) {
            $variants = [];
            $title = $game->title ?? '';
            $code = $game->code ?? '';
            if ($title) {
                $variants[] = strtolower(preg_replace('/[^a-z0-9]+/i','-', $title));
                $variants[] = strtolower(preg_replace('/[^a-z0-9]+/i','', $title));
            }
            if ($code) {
                $variants[] = strtolower(str_replace(['_'], ['-'], $code));
                $variants[] = strtolower(str_replace(['_'], [''], $code));
            }
            $variants[] = (string)$game->id;

            $candidates = [];
            foreach ($files as $f) {
                // normalize filename -> lowercase + remove non-alphanumeric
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
                    $game->image = $newPath;
                    $game->save();
                    $report[] = "Updated {$game->title} -> {$newPath}";
                    $updated++;
                } else {
                    $report[] = "Exists {$game->title} -> {$newPath}";
                }
            } elseif (count($candidates) > 1) {
                $report[] = "Multiple for {$game->title}: " . implode(', ', $candidates);
            } else {
                $report[] = "No match for {$game->title}";
            }
        }

        return response()->view('admin.sync_report', ['report'=>$report, 'updated'=>$updated, 'files'=>$files]);
    }
}
