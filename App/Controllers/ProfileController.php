<?php

namespace App\Controllers;

use App\Models\Friend;
use App\Models\Post;
use App\Models\User;
use App\Support\ImageUploader;
use Framework\Core\BaseController;
use Framework\Http\HttpException;
use Framework\Http\Request;
use Framework\Http\Responses\Response;

class ProfileController extends BaseController
{
    public function authorize(Request $request, string $action): bool
    {
        return $this->user->isLoggedIn();
    }

    private function getCurrentUser(): User
    {
        $identity = $this->user->getIdentity();
        if ($identity !== null && method_exists($identity, 'getId')) {
            $dbUser = User::getOne((int) $identity->getId());
            if ($dbUser !== null) {
                return $dbUser;
            }
        }
        throw new HttpException(401, 'Používateľ nie je prihlásený.');
    }

    public function index(Request $request): Response
    {
        return $this->html([
            'profileUser' => $this->getCurrentUser(),
            'errors' => [],
            'success' => $request->get('saved') === '1',
        ]);
    }

    public function save(Request $request): Response
    {
        if (!$request->isPost()) {
            throw new HttpException(405, 'Povolená je iba POST požiadavka.');
        }

        $profileUser = $this->getCurrentUser();

        $name = trim((string) $request->post('name'));
        $surname = trim((string) $request->post('surname'));
        $faculty = trim((string) $request->post('faculty'));
        $dorm = trim((string) $request->post('dorm'));
        $gender = trim((string) $request->post('gender'));
        $socials = trim((string) $request->post('socials'));
        $newPassword = (string) $request->post('new_password');

        $errors = [];
        if ($name === '' || mb_strlen($name) > 100) {
            $errors[] = 'Meno je povinné (max. 100 znakov).';
        }
        if ($surname === '' || mb_strlen($surname) > 100) {
            $errors[] = 'Priezvisko je povinné (max. 100 znakov).';
        }
         if (!in_array($dorm, ['', ...User::DORMS], true)) {
            $errors[] = 'Vyber platný internát.';
        }
        if (!in_array($gender, ['', ...User::GENDERS], true)) {
            $errors[] = 'Neplatná hodnota pohlavia.';
        }
        if (!in_array($faculty, ['', ...User::FACULTIES], true)) {
            $errors[] = 'Vyber platnú fakultu UNIZA.';
        }
        if ($newPassword !== '' && strlen($newPassword) < 6) {
            $errors[] = 'Nové heslo musí mať aspoň 6 znakov.';
        }

        $photoFile = $request->file('profile_pic');
        $hasNewPhoto = ($photoFile !== null && $photoFile->getError() !== UPLOAD_ERR_NO_FILE);
        $removePhoto = ($request->post('remove_profile_pic') === '1');

        if ($hasNewPhoto) {
            try {
                $newPath = ImageUploader::upload($photoFile, 1.0, '1:1 (štvorec)');
                ImageUploader::deleteIfUploaded($profileUser->getProfilePicPath());
                $profileUser->setProfilePicPath($newPath);
            } catch (\RuntimeException $e) {
                $errors[] = $e->getMessage();
            }
        } elseif ($removePhoto) {
            ImageUploader::deleteIfUploaded($profileUser->getProfilePicPath());
            $profileUser->setProfilePicPath(null);
        }

        $profileUser->setName($name);
        $profileUser->setSurname($surname);
        $profileUser->setFaculty($faculty !== '' ? $faculty : null);
        $profileUser->setDorm($dorm !== '' ? $dorm : null);
        $profileUser->setGender($gender !== '' ? $gender : null);
        $profileUser->setSocials($socials !== '' ? $socials : null);

        if (!empty($errors)) {
            return $this->html([
                'profileUser' => $profileUser,
                'errors' => $errors,
                'success' => false,
            ], 'index');
        }

        if ($newPassword !== '') {
            $profileUser->setPasswordHash(password_hash($newPassword, PASSWORD_DEFAULT));
        }

        $profileUser->save();

        return $this->redirect($this->url('profile.index', ['saved' => 1]));
    }

    public function show(Request $request): Response
    {
        $currentUser = $this->getCurrentUser();
        $targetId = (int) ($request->get('id') ?: $currentUser->getId());

        $profileUser = User::getOne($targetId);
        if ($profileUser === null) {
            throw new HttpException(404, 'Používateľ sa nenašiel.');
        }

        $posts = Post::getAll('user_id = ?', [$profileUser->getId()], 'id DESC');
        $friendIds = Friend::getFriendIds($currentUser->getId());
        $targetFriendsCount = count(Friend::getFriendIds($profileUser->getId()));

        return $this->html([
            'profileUser' => $profileUser,
            'posts' => $posts,
            'isOwnProfile' => $profileUser->getId() === $currentUser->getId(),
            'isFriend' => in_array($profileUser->getId(), $friendIds, true),
            'friendsCount' => $targetFriendsCount,
        ]);
    }
}