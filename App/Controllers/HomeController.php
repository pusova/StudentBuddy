<?php

namespace App\Controllers;

use Framework\Core\BaseController;
use Framework\Http\Request;
use Framework\Http\Responses\Response;
use App\Models\Post;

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

    /**
     * Displays the friends page.
     *
     * This action serves the main HTML view of the friends page, where users can see their friends and related posts.
     *
     * @return Response The response object containing the rendered HTML for the friends page.
     */
    public function friends(Request $request): Response
    {
        if (!$this->user->isLoggedIn()) {
            return $this->html([], 'welcome');
        }
        
        $posts = Post::getAll();
        return $this->html([
            'posts' => $posts,
        ]);
    }
}
