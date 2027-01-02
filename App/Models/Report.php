<?php

namespace App\Models;

use Framework\Core\Model;

class Report extends Model
{
    protected static ?string $tableName = 'reports';

    protected ?int $id = null;
    protected int $user_id = 0;
    protected ?int $reported_post_id = null;
    protected ?int $reported_user_id = null;
    protected string $reason = '';
    protected ?string $status = 'pending';

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getUserId(): int
    {
        return $this->user_id;
    }

    public function setUserId(int $userId): void
    {
        $this->user_id = $userId;
    }

    public function getReportedPostId(): ?int
    {
        return $this->reported_post_id;
    }

    public function setReportedPostId(?int $reportedPostId): void
    {
        $this->reported_post_id = $reportedPostId;
    }

    public function getReportedUserId(): ?int
    {
        return $this->reported_user_id;
    }

    public function setReportedUserId(?int $reportedUserId): void
    {
        $this->reported_user_id = $reportedUserId;
    }

    public function getReason(): string
    {
        return $this->reason;
    }

    public function setReason(string $reason): void
    {
        $this->reason = $reason;
    }

    public function getStatus(): ?string
    {
        return $this->status;
    }

    public function setStatus(?string $status): void
    {
        $this->status = $status;
    }

    public function reporter(): ?User
    {
        return $this->user_id ? User::getOne($this->user_id) : null;
    }

    public function reportedPost(): ?Post
    {
        return $this->reported_post_id ? Post::getOne($this->reported_post_id) : null;
    }

    public function reportedUser(): ?User
    {
        return $this->reported_user_id ? User::getOne($this->reported_user_id) : null;
    }
}