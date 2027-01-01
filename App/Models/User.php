<?php

namespace App\Models;

use Framework\Core\Model;

class User extends Model
{
    protected static ?string $tableName = 'users';

    protected ?int $id = null;
    protected string $name = '';
    protected string $surname = '';
    protected string $email = '';
    protected string $password_hash = '';
    protected ?string $gender = null;
    protected ?string $dorm = null;
    protected ?string $faculty = null;
    protected ?string $profile_pic_path = null;
    protected ?string $socials = null;
    protected string $role = 'user';
    public const FACULTIES = ['FRI', 'FEIT', 'FPEDAS', 'SjF', 'SvF', 'FBI'];
    public const DORMS = ['Veľký Diel', 'Hliny'];
    public const GENDERS = ['Žena', 'Muž', 'Iné'];

    public function getId(): ?int
    {
        return $this->id;
    }
    public function setId(?int $id): void
    {
        $this->id = $id;
    }

    public function getName(): string
    {
        return $this->name;
    }
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getSurname(): string
    {
        return $this->surname;
    }
    public function setSurname(string $surname): void
    {
        $this->surname = $surname;
    }

    public function getEmail(): string
    {
        return $this->email;
    }
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getPasswordHash(): string
    {
        return $this->password_hash;
    }
    public function setPasswordHash(string $passwordHash): void
    {
        $this->password_hash = $passwordHash;
    }

    public function getRole(): string
    {
        return $this->role;
    }
    public function setRole(string $role): void
    {
        $this->role = $role;
    }

    public function getFaculty(): ?string
    {
        return $this->faculty;
    }
    public function setFaculty(?string $faculty): void
    {
        $this->faculty = $faculty;
    }

    public function getDorm(): ?string
    {
        return $this->dorm;
    }
    public function setDorm(?string $dorm): void
    {
        $this->dorm = $dorm;
    }

    public function getProfilePicPath(): ?string
    {
        return $this->profile_pic_path;
    }
    public function setProfilePicPath(?string $profilePicPath): void
    {
        $this->profile_pic_path = $profilePicPath;
    }

    public function getFullName(): string
    {
        return trim($this->name . ' ' . $this->surname);
    }

    public function getShortName(): string
    {
        $initial = $this->surname ? strtoupper(substr($this->surname, 0, 1)) . '.' : '';
        return trim($this->name . ' ' . $initial);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }
    public function setGender(?string $gender): void
    {
        $this->gender = $gender;
    }

    public function getSocials(): ?string
    {
        return $this->socials;
    }
    public function setSocials(?string $socials): void
    {
        $this->socials = $socials;
    }

    public function getInitials(): string
    {
        return mb_strtoupper(mb_substr($this->name, 0, 1) . mb_substr($this->surname, 0, 1));
    }

    public function hasProfilePicture(): bool
    {
        return !empty($this->profile_pic_path);
    }
}
