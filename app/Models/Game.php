<?php

namespace App\Models;

use App\Core\Database;

class Game
{
    public static function coverUrl(?string $imageId, string $size = 't_cover_big'): string
    {
        if (!$imageId) {
            return '/img/no-cover.svg';
        }

        return "https://images.igdb.com/igdb/image/upload/$size/$imageId.jpg";
    }

    public static function findByIgdbId(int $igdbId): ?array
    {
        $stmt = Database::connection()->prepare('SELECT * FROM games WHERE igdb_id = ?');
        $stmt->execute([$igdbId]);

        return $stmt->fetch() ?: null;
    }

    public static function create(array $game): void
    {
        $stmt = Database::connection()->prepare(
            'INSERT INTO games (igdb_id, title, summary, developer, publisher, platforms, cover_image_id, background_image_id, release_date) 
            VALUES (:igdb_id, :title, :summary, :developer, :publisher, :platforms, :cover_image_id, :background_image_id, :release_date)'
        );
        $stmt->execute($game);
    }
}