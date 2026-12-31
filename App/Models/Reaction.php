<?php

namespace App\Models;

use Framework\Core\Model;
use Framework\DB\Connection;

class Reaction extends Model
{
    protected static ?string $tableName = 'reactions';

    protected int $id_post = 0;
    protected int $id_user = 0;
    protected string $reaction = 'like';

    public function getIdPost(): int
    {
        return $this->id_post;
    }

    public function getIdUser(): int
    {
        return $this->id_user;
    }

    public function getReaction(): string
    {
        return $this->reaction;
    }

    /**
     * Vráti pole ID príspevkov, ktoré má používateľ v obľúbených.
     * @return int[]
     */
    public static function getUserPostIds(int $userId, string $reaction = 'like'): array
    {
        $rows = self::getAll('id_user = ? AND reaction = ?', [$userId, $reaction]);
        return array_map(fn(self $r) => $r->getIdPost(), $rows);
    }

    /**
     * Prepne reakciu (ak existuje -> zmaže, inak -> pridá). Vráti true ak je teraz pridaná.
     */
    public static function toggle(int $postId, int $userId, string $reaction = 'like'): bool
    {
        $existing = self::getAll('id_post = ? AND id_user = ?', [$postId, $userId]);
        $conn = Connection::getInstance();

        if (!empty($existing)) {
            $stmt = $conn->prepare('DELETE FROM `reactions` WHERE `id_post` = ? AND `id_user` = ?');
            $stmt->execute([$postId, $userId]);
            return false;
        }

        $stmt = $conn->prepare('INSERT INTO `reactions` (`id_post`, `id_user`, `reaction`) VALUES (?, ?, ?)');
        $stmt->execute([$postId, $userId, $reaction]);
        return true;
    }
}