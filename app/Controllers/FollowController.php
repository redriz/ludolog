<?php

namespace App\Controllers;

use App\Core\Auth;
use App\Core\ErrorPage;
use App\Core\HeaderData;
use App\Core\PreviousPage;
use App\Models\Follow;
use App\Models\Notification;
use App\Models\User;

class FollowController
{
    public function followers(): void
    {
        $userId = Auth::requireLogin('/followers');
        $profile = null;
        $activeTab = 'followers';
        $people = Follow::followers($userId, 'accepted');
        $followerCount = count($people);
        $followingCount = Follow::countFollowing($userId);

        require dirname(__DIR__) . '/Views/users/follows.php';
    }

    public function following(): void
    {
        $userId = Auth::requireLogin('/following');
        $profile = null;
        $activeTab = 'following';
        $people = Follow::following($userId);
        $followerCount = count(Follow::followers($userId, 'accepted'));
        $followingCount = Follow::countFollowing($userId);

        require dirname(__DIR__) . '/Views/users/follows.php';
    }

    public function userFollowers(string $username): void
    {
        $this->showProfileList($username, 'followers');
    }

    public function userFollowing(string $username): void
    {
        $this->showProfileList($username, 'following');
    }

    private function showProfileList(string $username, string $activeTab): void
    {
        $profile = $this->findUser($username);
        $profileId = (int) $profile['id'];
        $viewerId = (int) ($_SESSION['user_id'] ?? 0);

        if ($profileId === $viewerId) {
            header('Location: /' . $activeTab);
            exit;
        }

        if ($profile['is_private'] && Follow::status($viewerId, $profileId) !== 'accepted') {
            header('Location: /users/' . rawurlencode($profile['username']));
            exit;
        }

        $followers = Follow::followers($profileId, 'accepted');
        $following = array_filter(Follow::following($profileId), fn(array $person): bool => $person['status'] === 'accepted');
        $followerCount = count($followers);
        $followingCount = count($following);
        $people = $activeTab === 'followers' ? $followers : $following;
        $viewerStatuses = Follow::statusesBy($viewerId);

        require dirname(__DIR__) . '/Views/users/follows.php';
    }

    public function requests(): void
    {
        $userId = Auth::requireLogin('/follow-requests');

        if (!HeaderData::$isPrivate) {
            header('Location: /notifications');
            exit;
        }

        $requests = Follow::followers($userId, 'pending');

        require dirname(__DIR__) . '/Views/users/follow-requests.php';
    }

    public function toggle(string $username): void
    {
        $userId = Auth::requireLogin('/users/' . rawurlencode($username));
        $user = $this->findUser($username);
        $targetId = (int) $user['id'];

        if ($targetId !== $userId) {
            if (Follow::status($userId, $targetId)) {
                Follow::delete($userId, $targetId);
                Notification::delete($targetId, $userId, 'follow');
                Notification::delete($targetId, $userId, 'follow_request');
            } else {
                $isPrivate = (bool) $user['is_private'];
                Follow::create($userId, $targetId, $isPrivate ? 'pending' : 'accepted');
                Notification::create($targetId, $userId, $isPrivate ? 'follow_request' : 'follow');
            }
        }

        $this->redirectBack($user['username']);
    }

    public function accept(string $username): void
    {
        $userId = Auth::requireLogin('/followers');
        $follower = $this->findUser($username);
        $followerId = (int) $follower['id'];

        if (Follow::accept($followerId, $userId)) {
            Notification::acceptRequest($userId, $followerId);
            Notification::create($followerId, $userId, 'follow_accepted');
        }

        $this->redirectBack($follower['username']);
    }

    public function remove(string $username): void
    {
        $userId = Auth::requireLogin('/followers');
        $follower = $this->findUser($username);
        $followerId = (int) $follower['id'];

        Follow::delete($followerId, $userId);
        Notification::delete($userId, $followerId, 'follow');
        Notification::delete($userId, $followerId, 'follow_request');
        Notification::delete($followerId, $userId, 'follow_accepted');

        $this->redirectBack($follower['username']);
    }

    private function findUser(string $username): array
    {
        $user = User::findByUsername($username);

        if (!$user) {
            ErrorPage::notFound('Utilizador não encontrado.');
            exit;
        }

        return $user;
    }

    private function redirectBack(string $username): never
    {
        header('Location: ' . PreviousPage::path('/users/' . rawurlencode($username)));
        exit;
    }
}
