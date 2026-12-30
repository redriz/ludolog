<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\ErrorPage;
use App\Models\Game;
use App\Models\Review;
use App\Models\User;
use App\Services\IgdbService;
use RuntimeException;

class BackgroundController
{
    public function options(string $igdbId): void
    {
        $userId = Auth::requireLogin('/');
        $results = [];

        header('Content-Type: application/json; charset=utf-8');

        if (!$this->reviewedGame($userId, (int) $igdbId)) {
            http_response_code(403);
            echo json_encode(['error' => 'Escreva uma resenha deste jogo para desbloquear os fundos.']);
            return;
        }

        try {
            foreach ($this->backgrounds((int) $igdbId) as $imageId) {
                $results[] = ['id' => $imageId, 'url' => Game::coverUrl($imageId, 't_screenshot_med')];
            }
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            http_response_code(503);
            echo json_encode(['error' => 'Não foi possível carregar os fundos. Tente de novo daqui a pouco.']);
            return;
        }

        echo json_encode($results);
    }

    public function update(): void
    {
        $userId = Auth::requireLogin('/');
        $igdbId = (int) ($_POST['game'] ?? 0);
        $imageId = $_POST['image'] ?? '';
        $game = $this->reviewedGame($userId, $igdbId);

        try {
            $isAvailable = $game && in_array($imageId, $this->backgrounds($igdbId), true);
        } catch (RuntimeException $e) {
            error_log($e->getMessage());
            ErrorPage::show(503, 'Serviço indisponível', 'Não foi possível guardar o fundo. Tente de novo daqui a pouco.');
            return;
        }

        if (!$isAvailable) {
            ErrorPage::show(403, 'Fundo não disponível', 'Só pode usar fundos de jogos que já avaliou.');
            return;
        }

        User::updateBackground($userId, (int) $game['id'], $imageId);
        $this->redirectToProfile();
    }

    public function delete(): void
    {
        User::updateBackground(Auth::requireLogin('/'), null, null);
        $this->redirectToProfile();
    }

    private function reviewedGame(int $userId, int $igdbId): ?array
    {
        $game = Game::findByIgdbId($igdbId);

        return $game && Review::findByUserAndGame($userId, (int) $game['id']) ? $game : null;
    }

    private function backgrounds(int $igdbId): array
    {
        return $_SESSION['backgrounds'][$igdbId] ??= IgdbService::backgrounds($igdbId);
    }

    private function redirectToProfile(): void
    {
        header('Location: /users/' . rawurlencode($_SESSION['username']));
        exit;
    }
}
