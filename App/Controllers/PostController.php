<?php

namespace App\Controllers;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use App\Models\Reaction;
use App\Models\Category;
use App\Models\Report;
use App\Support\ImageUploader;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class PostController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    private function getCurrentUser(): User
    {
        $identity = $this->user->getIdentity();
        if ($identity instanceof User) {
            return $identity;
        }
        if ($identity !== null && method_exists($identity, 'getId')) {
            $dbUser = User::getOne($identity->getId());
            if ($dbUser !== null) {
                return $dbUser;
            }
        }
        throw new HttpException(401, 'Používateľ nie je prihlásený.');
    }

    private function ensureCanModify(int $ownerId): void
    {
        $currentUser = $this->getCurrentUser();
        if ($ownerId !== $currentUser->getId() && !$currentUser->isAdmin()) {
            throw new HttpException(403, 'Nemáš oprávnenie upravovať alebo mazať cudzí obsah.');
        }
    }

    public function index(Request $request): Response
    {
        return $this->redirect($this->url('post.myposts'));
    }

    public function myposts(Request $request): Response
    {
        $currentUser = $this->getCurrentUser();
        $posts = Post::getAll('user_id = ?', [$currentUser->getId()], 'id DESC');

        return $this->html([
            'posts' => $posts,
        ]);
    }

    public function add(Request $request): Response
    {
        return $this->html([
            'post' => new Post(),
            'errors' => [],
        ]);
    }

    public function edit(Request $request): Response
    {
        $post = $this->findPost($request);
        $this->ensureCanModify($post->getUserId());

        return $this->html([
            'post' => $post,
            'errors' => [],
        ]);
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $currentUser = $this->getCurrentUser();
        $id = (int) $request->value('id');

        if ($id > 0) {
            $post = $this->findPost($request);
            $this->ensureCanModify($post->getUserId());
        } else {
            $post = new Post();
            $post->setUserId($currentUser->getId());
        }

        $data = $request->post();
        $categoryId = (int) ($data['category_id'] ?? 0);
        $title = trim((string) ($data['title'] ?? ''));
        $description = trim((string) ($data['description'] ?? ''));
        $location = trim((string) ($data['location'] ?? ''));
        $dateRaw = trim((string) ($data['date_planned'] ?? ''));
        $capacityRaw = trim((string) ($data['capacity'] ?? ''));
        $priceRaw = trim((string) ($data['price'] ?? ''));$photoFile = $request->file('photo');
        if ($photoFile !== null && $photoFile->getError() !== UPLOAD_ERR_NO_FILE) {
            try {
                $newPhotoPath = ImageUploader::upload($photoFile, 16 / 9, '16:9');
                ImageUploader::deleteIfUploaded($post->getPhotoPath());
                $post->setPhotoPath($newPhotoPath);
            } catch (\RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        }

        $errors = [];

        if (Category::getOne($categoryId) === null) {
            $errors[] = 'Vyber platnú kategóriu.';
        }
        if ($title === '' || mb_strlen($title) > 150) {
            $errors[] = 'Názov príspevku je povinný (max. 150 znakov).';
        }
        if ($description === '') {
            $errors[] = 'Popis je povinný.';
        }
        if ($location === '' || mb_strlen($location) > 100) {
            $errors[] = 'Lokalita je povinná (max. 100 znakov).';
        }

        $dateFormatted = '';
        if ($dateRaw === '') {
            $errors[] = 'Plánovaný dátum a čas je povinný.';
        } else {
            $ts = strtotime($dateRaw);
            if ($ts === false) {
                $errors[] = 'Neplatný formát dátumu.';
            } else {
                $dateFormatted = date('Y-m-d H:i:s', $ts);
            }
        }

        if ($capacityRaw !== '') {
            if (!ctype_digit($capacityRaw)) {
                $errors[] = 'Kapacita musí byť celé nezáporné číslo.';
            } else {
                $capacity = (int) $capacityRaw;
            }
        }

        $price = null;
        if ($priceRaw !== '') {
            if (!is_numeric($priceRaw) || (float) $priceRaw < 0) {
                $errors[] = 'Cena nemôže byť záporná.';
            } else {
                $price = (float) $priceRaw;
            }
        }

        // Naplníme model, aby sa pri chybe zachovali vyplnené hodnoty vo formulári
        $post->setCategoryId(Category::getOne($categoryId) ? $categoryId : 1);
        $post->setTitle($title);
        $post->setDescription($description);
        $post->setLocation($location);
        $post->setDatePlanned($dateFormatted);
        $post->setCapacity($capacity ?? 0);
        $post->setPrice($price);
        $photoFile = $request->file('photo');
        $hasNewPhoto = ($photoFile !== null && $photoFile->getError() !== UPLOAD_ERR_NO_FILE);
        $removePhoto = ($request->post('remove_photo') === '1');

        if ($hasNewPhoto) {
            try {
                $newPhotoPath = ImageUploader::upload($photoFile, 16 / 9, '16:9');
                ImageUploader::deleteIfUploaded($post->getPhotoPath());
                $post->setPhotoPath($newPhotoPath);
            } catch (\RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        } elseif ($removePhoto) {
            ImageUploader::deleteIfUploaded($post->getPhotoPath());
            $post->setPhotoPath('');
        }

        if (!empty($errors)) {
            return $this->html([
                'post' => $post,
                'errors' => $errors,
            ], $id > 0 ? 'edit' : 'add');
        }

        $post->setDateUpdated(date('Y-m-d H:i:s'));
        $post->save();

        return $this->redirect($this->url('post.myposts'));
    }

    public function delete(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $post = $this->findPost($request);
        $this->ensureCanModify($post->getUserId());

        // Najprv zmažeme komentáre kvôli cudzím kľúčom v DB
        foreach ($post->comments() as $comment) {
            $comment->delete();
        }
        ImageUploader::deleteIfUploaded($post->getPhotoPath());
        $post->delete();

        return $this->redirect($this->url('post.myposts'));
    }

    public function findPost(Request $request): Post
    {
        $post = Post::getOne((int) $request->value('id'));
        if ($post === null) {
            throw new HttpException(404, 'Príspevok sa nenašiel');
        }

        return $post;
    }

    public function toggleReaction(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $post = $this->findPost($request);
        $currentUser = $this->getCurrentUser();
        $liked = Reaction::toggle($post->getId(), $currentUser->getId());

        return $this->json([
            'liked' => $liked,
            'postId' => $post->getId(),
        ]);
    }

    public function detail(Request $request): Response
    {
        $post = $this->findPost($request);

        $perPage = 10;
        $page = max(1, (int) ($request->get('page') ?? 1));
        $totalComments = Comment::getCount('post_id = ?', [$post->getId()]);
        $totalPages = max(1, (int) ceil($totalComments / $perPage));
        $page = min($page, $totalPages);
        $offset = ($page - 1) * $perPage;

        $comments = Comment::getAll('post_id = ?', [$post->getId()], 'id DESC', $perPage, $offset);

        return $this->html([
            'post' => $post,
            'comments' => $comments,
            'totalComments' => $totalComments,
            'page' => $page,
            'totalPages' => $totalPages,
            'paginationAction' => 'post.detail',
            'paginationParams' => ['id' => $post->getId()],
        ]);
    }

    public function comment(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $post = $this->findPost($request);
        $currentUser = $this->getCurrentUser();
        $content = trim((string) $request->post('content'));

        if ($content !== '') {
            $comment = new Comment();
            $comment->setPostId($post->getId());
            $comment->setUserId($currentUser->getId());
            $comment->setContent($content);
            $comment->save();
        }

        return $this->redirect($this->url('post.detail', ['id' => $post->getId()]));
    }

    public function editComment(Request $request): Response
    {
        $commentId = (int) $request->value('id');
        $comment = Comment::getOne($commentId);

        if ($comment === null) {
            throw new HttpException(404, 'Komentár sa nenašiel');
        }

        $this->ensureCanModify($comment->getUserId());

        if ($request->isPost()) {
            $content = trim((string) $request->post('content'));
            if ($content !== '') {
                $comment->setContent($content);
                $comment->save();
            }
        }

        return $this->redirect($this->url('post.detail', ['id' => $comment->getPostId()]));
    }

    public function deleteComment(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $commentId = (int) $request->value('id');
        $comment = Comment::getOne($commentId);

        if ($comment === null) {
            throw new HttpException(404, 'Komentár sa nenašiel');
        }

        $this->ensureCanModify($comment->getUserId());

        $postId = $comment->getPostId();
        $comment->delete();

        return $this->redirect($this->url('post.detail', ['id' => $postId]));
    }

    public function report(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $post = $this->findPost($request);
        $currentUser = $this->getCurrentUser();

        if ($post->getUserId() === $currentUser->getId()) {
            throw new HttpException(400, 'Nemôžeš nahlásiť vlastný príspevok.');
        }

        $reason = trim((string) $request->post('reason'));
        if ($reason === '' || mb_strlen($reason) > 500) {
            return $this->redirect($this->url('post.detail', ['id' => $post->getId(), 'reported' => 0]));
        }

        $report = new Report();
        $report->setUserId($currentUser->getId());
        $report->setReportedPostId($post->getId());
        $report->setReportedUserId($post->getUserId());
        $report->setReason($reason);
        $report->setStatus('pending');
        $report->save();

        return $this->redirect($this->url('post.detail', ['id' => $post->getId(), 'reported' => 1]));
    }
}