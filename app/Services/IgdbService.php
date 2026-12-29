<?php

namespace App\Services;

use RuntimeException;

class IgdbService
{
    public static function search(string $term): array
    {
        $term = str_replace(['"', '\\'], '', $term);

        return self::post(
            'https://api.igdb.com/v4/games',
            "search \"$term\"; fields name, cover.image_id; limit 12;",
            [
                'Client-ID: ' . $_ENV['IGDB_CLIENT_ID'],
                'Authorization: Bearer ' . self::token(),
            ]
        );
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
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => $body,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 10,
        ]);

        $response = curl_exec($curl);
        $status = curl_getinfo($curl, CURLINFO_HTTP_CODE);

        if ($response === false || $status !== 200) {
            throw new RuntimeException("Erro na API (código $status)");
        }

        return json_decode($response, true);
    }
}