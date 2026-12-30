<?php

namespace App\Controllers;

use App\Models\User;
use App\Services\AvatarService;
use InvalidArgumentException;

class AvatarController
{
    public function update(): void
    {
        $user = $this->currentUser();

        try {
            $filename = AvatarService::store(
                $_FILES['photo'] ?? [],
                (float) ($_POST['x'] ?? 0),
                (float) ($_POST['y'] ?? 0),
                (float) ($_POST['size'] ?? 0)
            );
        } catch (InvalidArgumentException $e) {
            $this->send(422, ['error' => $e->getMessage()]);
            return;
        }

        User::updateAvatar((int) $user['id'], $filename);
        AvatarService::delete($user['avatar']);
        $this->send(200, ['ok' => true]);
    }

    public function delete(): void
    {
        $user = $this->currentUser();

        AvatarService::delete($user['avatar']);
        User::updateAvatar((int) $user['id'], null);
        $this->send(200, ['ok' => true]);
    }

    private function currentUser(): array
    {
        $user = User::findById((int) ($_SESSION['user_id'] ?? 0));

        if (!$user) {
            $this->send(401, ['error' => 'A sua sessão terminou. Entre de novo.']);
            exit;
        }

        return $user;
    }

    private function send(int $code, array $data): void
    {
        http_response_code($code);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data);
    }
}
