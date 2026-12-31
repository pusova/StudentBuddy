<?php

namespace App\Models;

use Framework\Core\Model;

class Category extends Model
{
    protected static ?string $tableName = 'categories';

    protected ?int $id = null;
    protected string $cat_title = '';
    protected ?string $icon = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCatTitle(): string
    {
        return $this->cat_title;
    }

    public function getIcon(): ?string
    {
        return $this->icon;
    }

    public function getDisplayLabel(): string
    {
        $icon = $this->icon ?: match ($this->id) {
            1 => '🚗',
            2 => '🎉',
            3 => '📦',
            default => '📌',
        };
        return $icon . ' ' . mb_strtoupper($this->cat_title);
    }
}