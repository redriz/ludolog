<?php

namespace App\Services;

use CurlHandle;
use RuntimeException;

class IgdbService
{
    public static function search(string $term): array
    {
        $term = trim(str_replace(['"', '\\'], '', $term));

        if ($term === '') {
            return [];
        }

        $filters = [];

        foreach (array_slice(preg_split('/\s+/u', $term), 0, 6) as $word) {
            $filters[] = self::wordFilter($word);
        }

        $fields = 'fields name, cover.image_id, total_rating_count, first_release_date;';
        $where = 'where version_parent = null & game_type = (0,8,9,10)';

        [$partial, $complete] = self::postAll('https://api.igdb.com/v4/games', [
            "$fields $where & " . implode(' & ', $filters) . '; sort total_rating_count desc; limit 50;',
            "search \"$term\"; $fields $where; limit 50;",
        ], [
            'Client-ID: ' . $_ENV['IGDB_CLIENT_ID'],
            'Authorization: Bearer ' . self::token(),
        ]);

        $games = array_values(array_column([...$partial, ...$complete], null, 'id'));

        usort($games, fn($a, $b) => ($b['total_rating_count'] ?? 0) <=> ($a['total_rating_count'] ?? 0));

        return array_slice($games, 0, 12);
    }

    private static function wordFilter(string $word): string
    {
        if (preg_match("/^[a-z0-9][a-z0-9'-]*$/iD", $word)) {
            $slug = strtolower(str_replace("'", '-', $word));

            return "(slug ~ \"$slug\"* | slug ~ *\"-$slug\"*)";
        }

        return "(name ~ \"$word\"* | name ~ *\" $word\"*)";
    }

    private static function backgroundId(array $game): ?string
    {
        $best = null;

        foreach (self::suitableArtworks($game) as $image) {
            if ($image['width'] > ($best['width'] ?? 0)) {
                $best = $image;
            }
        }

        return $best['image_id'] ?? $game['screenshots'][0]['image_id'] ?? null;
    }

    private static function suitableArtworks(array $game): array
    {
        return array_filter($game['artworks'] ?? [], function (array $image): bool {
            $width = $image['width'] ?? 0;
            $ratio = $width / max(1, $image['height'] ?? 0);

            return $width >= 1200 && $ratio >= 1.3 && $ratio <= 2.4 && empty($image['alpha_channel']);
        });
    }

    public static function backgrounds(int $id): array
    {
        $result = self::post(
            'https://api.igdb.com/v4/games',
            "fields artworks.image_id, artworks.width, artworks.height, artworks.alpha_channel, screenshots.image_id; where id = $id;",
            [
                'Client-ID: ' . $_ENV['IGDB_CLIENT_ID'],
                'Authorization: Bearer ' . self::token(),
            ]
        );
        $game = $result[0] ?? [];
        $images = [...self::suitableArtworks($game), ...$game['screenshots'] ?? []];

        return array_slice(array_values(array_unique(array_column($images, 'image_id'))), 0, 40);
    }

    private static function token(): string
    {
        if (($_SESSION['igdb_expires'] ?? 0) > time()) {
            return $_SESSION['igdb_token'];
        }

        $data = self::post('https://id.twitch.tv/oauth2/token', http_build_query([
            'client_id' => $_ENV['IGDB_CLIENT_ID'],
            'client_secret' => $_ENV['IGDB_CLIENT_SECRET'],
            'grant_type' => 'client_credentials',
        ]));

        $_SESSION['igdb_token'] = $data['access_token'];
        $_SESSION['igdb_expires'] = time() + $data['expires_in'] - 60;

        return $data['access_token'];
    }

    private static function post(string $url, string $body, array $headers = []): array
    {
        return self::postAll($url, [$body], $headers)[0];
    }

    private static function postAll(string $url, array $bodies, array $headers = []): array
    {
        $multi = curl_multi_init();
        $requests = [];

        foreach ($bodies as $body) {
            $curl = curl_init($url);
            curl_setopt_array($curl, [
                CURLOPT_POST => true,
                CURLOPT_POSTFIELDS => $body,
                CURLOPT_HTTPHEADER => $headers,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_TIMEOUT => 10,
            ]);
            curl_multi_add_handle($multi, $curl);
            $requests[] = $curl;
        }

        do {
            curl_multi_exec($multi, $running);

            if ($running) {
                curl_multi_select($multi);
            }
        } while ($running);

        return array_map(self::readResponse(...), $requests);
    }

    private static function readResponse(CurlHandle $curl): array
    {
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($status === 401) {
            unset($_SESSION['igdb_token'], $_SESSION['igdb_expires']);
        }

        if ($status !== 200) {
            throw new RuntimeException("Erro na API (código $status)");
        }

        $data = json_decode((string) curl_multi_getcontent($curl), true);

        if (!is_array($data)) {
            throw new RuntimeException('Resposta inválida da API');
        }

        return $data;
    }

    public static function find(int $id): ?array
    {
        $result = self::post(
            'https://api.igdb.com/v4/games',
            "fields name, summary, first_release_date, cover.image_id, platforms.name, 
            artworks.image_id, artworks.width, artworks.height, artworks.alpha_channel, screenshots.image_id,
            involved_companies.developer, involved_companies.publisher, 
            involved_companies.company.name; where id = $id;",
            [
                'Client-ID: ' . $_ENV['IGDB_CLIENT_ID'],
                'Authorization: Bearer ' . self::token(),
            ]
        );

        if (!$result) {
            return null;
        }

        $game = $result[0];
        $developers = [];
        $publishers = [];

        foreach ($game['involved_companies'] ?? [] as $item) {
            if ($item['developer']) {
                $developers[] = $item['company']['name'];
            }
            if ($item['publisher']) {
                $publishers[] = $item['company']['name'];
            }
        }

        return [
            'igdb_id' => $id,
            'title' => $game['name'],
            'summary' => $game['summary'] ?? null,
            'developer' => mb_substr(implode(', ', $developers), 0, 255),
            'publisher' => mb_substr(implode(', ', $publishers), 0, 255),
            'platforms' => mb_substr(implode(', ', array_column($game['platforms'] ?? [], 'name')), 0, 500),
            'cover_image_id' => $game['cover']['image_id'] ?? null,
            'background_image_id' => self::backgroundId($game),
            'release_date' => isset($game['first_release_date']) ? gmdate('Y-m-d', $game['first_release_date']) : null,
        ];
    }
}