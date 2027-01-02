<?php

namespace App\Controllers;

use App\Models\Post;
use App\Models\Report;
use App\Models\User;
use App\Support\ImageUploader;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class AdminController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        if (!$this->user->isLoggedIn()) {
            return false;
        }
        $identity = $this->user->getIdentity();
        if ($identity !== null && method_exists($identity, 'getId')) {
            $dbUser = User::getOne((int) $identity->getId());
            return $dbUser !== null && $dbUser->isAdmin();
        }
        return false;
    }

    private function getCurrentAdminId(): int
    {
        $identity = $this->user->getIdentity();
        return ($identity && method_exists($identity, 'getId')) ? (int) $identity->getId() : 0;
    }

    public function index(Request $request): Response
    {
        $reports = Report::getAll(null, [], 'id DESC');
        $users = User::getAll(null, [], 'id DESC');
        $postsCount = Post::getCount();

        return $this->html([
            'reports' => $reports,
            'users' => $users,
            'postsCount' => $postsCount,
            'currentAdminId' => $this->getCurrentAdminId(),
        ]);
    }

    public function dismissReport(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $report = Report::getOne((int) $request->post('id'));
        if ($report !== null) {
            $report->setStatus('dismissed');
            $report->save();
        }

        return $this->redirect($this->url('admin.index'));
    }

    public function deleteReportedPost(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $report = Report::getOne((int) $request->post('report_id'));
        if ($report !== null && $report->getReportedPostId()) {
            $post = Post::getOne($report->getReportedPostId());
            if ($post !== null) {
                ImageUploader::deleteIfUploaded($post->getPhotoPath());
                foreach ($post->comments() as $comment) {
                    $comment->delete();
                }
                $post->delete();
            }
        }

        return $this->redirect($this->url('admin.index'));
    }

    public function toggleRole(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $targetId = (int) $request->post('id');
        if ($targetId === $this->getCurrentAdminId()) {
            throw new HttpException(400, 'Nemôžeš zmeniť rolu sám sebe.');
        }

        $targetUser = User::getOne($targetId);
        if ($targetUser !== null) {
            $targetUser->setRole($targetUser->isAdmin() ? 'user' : 'admin');
            $targetUser->save();
        }

        return $this->redirect($this->url('admin.index'));
    }

    public function deleteUser(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $targetId = (int) $request->post('id');
        if ($targetId === $this->getCurrentAdminId()) {
            throw new HttpException(400, 'Nemôžeš vymazať vlastný účet.');
        }

        $targetUser = User::getOne($targetId);
        if ($targetUser !== null) {
            ImageUploader::deleteIfUploaded($targetUser->getProfilePicPath());
            $targetUser->delete();
        }

        return $this->redirect($this->url('admin.index'));
    }
}