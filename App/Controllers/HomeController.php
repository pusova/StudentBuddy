<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\HttpException;
use Framework\Http\Responses\Response;
use App\Models\Post;
use App\Models\User;
use App\Models\Friend;

/**
 * Class HomeController
 * Handles actions related to the home page and other public actions.
 *
 * This controller includes actions that are accessible to all users, including a default landing page and a contact
 * page. It provides a mechanism for authorizing actions based on user permissions.
 *
 * @package App\Controllers
 */
class HomeController extends BaseController
{
    /**
     * Authorizes controller actions based on the specified action name.
     *
     * In this implementation, all actions are authorized unconditionally.
     *
     * @param string $action The action name to authorize.
     * @return bool Returns true, allowing all actions.
     */
    public function authorize(Request $request, string $action): bool
    {
        return true;
    }

    /**
     * Displays the default home page.
     *
     * This action serves the main HTML view of the home page.
     *
     * @return Response The response object containing the rendered HTML for the home page.
     */
    public function index(Request $request): Response
    {
        if (!$this->user->isLoggedIn()) {
            return $this->html([], 'welcome');
        }
        $posts = Post::getAll();

        return $this->html([
            'posts' => $posts,
        ]);
    }

    private function getCurrentUserId(): int
    {
        $identity = $this->user->getIdentity();
        if ($identity !== null && method_exists($identity, 'getId')) {
            return (int) $identity->getId();
        }
        throw new HttpException(401, 'Používateľ nie je prihlásený.');
    }

    public function friends(Request $request): Response
    {
        if (!$this->user->isLoggedIn()) {
            return $this->html([], 'welcome');
        }

        $currentUserId = $this->getCurrentUserId();
        $friendIds = Friend::getFriendIds($currentUserId);

        $friends = [];
        $posts = [];
        if (!empty($friendIds)) {
            $placeholders = implode(', ', array_fill(0, count($friendIds), '?'));
            $friends = User::getAll("id IN ($placeholders)", $friendIds, 'name ASC');
            $posts = Post::getAll("user_id IN ($placeholders)", $friendIds, 'id DESC');
        }

        return $this->html([
            'posts' => $posts,
            'friends' => $friends,
        ]);
    }

    public function searchUsers(Request $request): Response
    {
        if (!$this->user->isLoggedIn()) {
            throw new HttpException(401, 'Používateľ nie je prihlásený.');
        }

        $currentUserId = $this->getCurrentUserId();
        $query = trim((string) $request->get('q'));

        if (mb_strlen($query) < 2) {
            return $this->json([]);
        }

        $like = '%' . addcslashes($query, '%_\\') . '%';
        $matches = User::getAll(
            'id != ? AND (name LIKE ? OR surname LIKE ? OR email LIKE ?)',
            [$currentUserId, $like, $like, $like],
            'name ASC',
            8
        );

        $friendIds = Friend::getFriendIds($currentUserId);
        $result = [];
        foreach ($matches as $u) {
            $result[] = [
                'id' => (int) $u->getId(),
                'shortName' => $u->getShortName(),
                'initials' => $u->getInitials(),
                'faculty' => $u->getFaculty() ?? '',
                'isFriend' => in_array((int) $u->getId(), $friendIds, true),
            ];
        }

        return $this->json($result);
    }

    public function toggleFriend(Request $request): Response
    {
        if (!$this->user->isLoggedIn()) {
            throw new HttpException(401, 'Používateľ nie je prihlásený.');
        }
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $currentUserId = $this->getCurrentUserId();
        $targetUserId = (int) $request->post('user_id');

        if ($targetUserId <= 0 || $targetUserId === $currentUserId || User::getOne($targetUserId) === null) {
            throw new HttpException(400, 'Neplatný používateľ.');
        }

        $isFriend = Friend::toggle($currentUserId, $targetUserId);

        return $this->json([
            'isFriend' => $isFriend,
            'userId' => $targetUserId,
        ]);
    }
}
