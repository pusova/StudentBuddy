<?php

namespace App\Auth;

use App\Models\User;
use Framework\Auth\SessionAuthenticator;
use Framework\Core\IIdentity;

class DbAuthenticator extends SessionAuthenticator
{
    protected function authenticate(string $email, string $password): ?IIdentity
    {
        $normalizedEmail = strtolower(trim($email));
        if ($normalizedEmail === '' || $password === '') {
            return null;
        }

        $users = User::getAll('LOWER(email) = ?', [$normalizedEmail]);
        if (empty($users)) {
            return null;
        }

        /** @var User $user */
        $user = $users[0];
        $hash = (string) $user->getPasswordHash();

        if ($hash === '' || !password_verify($password, $hash)) {
            return null;
        }

        $fullName = trim($user->getName() . ' ' . $user->getSurname());

        return new UserIdentity(
            id: (int) $user->getId(),
            name: $fullName !== '' ? $fullName : (string) $user->getEmail(),
            email: (string) $user->getEmail(),
            role: (string) ($user->getRole() ?: 'user')
        );
    }
}