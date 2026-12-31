<?php

namespace App\Models;

use Framework\Core\Model;

class Friend extends Model
{
    protected static ?string $tableName = 'friends';

    protected ?int $id = null;
    protected int $user_id_1 = 0;
    protected int $user_id_2 = 0;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId1(): int
    {
        return $this->user_id_1;
    }

    public function setUserId1(int $userId1): void
    {
        $this->user_id_1 = $userId1;
    }

    public function getUserId2(): int
    {
        return $this->user_id_2;
    }

    public function setUserId2(int $userId2): void
    {
        $this->user_id_2 = $userId2;
    }

    /**
     * Vráti pole ID všetkých kamarátov daného používateľa.
     * @return int[]
     */
    public static function getFriendIds(int $userId): array
    {
        $rows = self::getAll('user_id_1 = ? OR user_id_2 = ?', [$userId, $userId]);
        $ids = [];
        foreach ($rows as $row) {
            $ids[] = ($row->getUserId1() === $userId) ? $row->getUserId2() : $row->getUserId1();
        }
        return array_values(array_unique($ids));
    }

    /**
     * Pridá alebo odoberie kamarátstvo medzi dvoma používateľmi. Vráti true, ak sú teraz kamaráti.
     */
    public static function toggle(int $userA, int $userB): bool
    {
        if ($userA === $userB) {
            return false;
        }

        $u1 = min($userA, $userB);
        $u2 = max($userA, $userB);

        $existing = self::getAll('user_id_1 = ? AND user_id_2 = ?', [$u1, $u2]);
        if (!empty($existing)) {
            $existing[0]->delete();
            return false;
        }

        $friend = new self();
        $friend->setUserId1($u1);
        $friend->setUserId2($u2);
        $friend->save();
        return true;
    }
}