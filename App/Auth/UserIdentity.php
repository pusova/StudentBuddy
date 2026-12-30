<?php

namespace App\Auth;

use Framework\Core\IIdentity;

class UserIdentity implements IIdentity
{
    public function __construct(
        private int $id,
        private string $name,
        private string $email,
        private string $role = 'user'
    ) {
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getRole(): string
    {
        return $this->role;
    }

    public function getInitials(): string
{
    $parts = preg_split('/\s+/', trim($this->getName()));
    if (count($parts) >= 2) {
        return mb_strtoupper(mb_substr($parts[0], 0, 1) . mb_substr($parts[1], 0, 1));
    }
    if (method_exists($this, 'getId') && $this->getId()) {
        $user = \App\Models\User::getOne($this->getId());
        if ($user) {
            return $user->getInitials();
        }
    }
    return mb_strtoupper(mb_substr($this->getName(), 0, 2));
}
}