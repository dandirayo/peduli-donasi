<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Discussion extends Model
{
    use HasFactory;

    public const THEME_OPTIONS = [
        'question' => [
            'label' => 'Pertanyaan',
            'icon' => 'fa-circle-question',
        ],
        'discussion' => [
            'label' => 'Diskusi',
            'icon' => 'fa-comments',
        ],
        'donation-tips' => [
            'label' => 'Tips Donasi',
            'icon' => 'fa-lightbulb',
        ],
        'item-needs' => [
            'label' => 'Kebutuhan Barang',
            'icon' => 'fa-box-open',
        ],
        'impact-story' => [
            'label' => 'Cerita Dampak',
            'icon' => 'fa-seedling',
        ],
        'technical-help' => [
            'label' => 'Bantuan Teknis',
            'icon' => 'fa-screwdriver-wrench',
        ],
        'announcement' => [
            'label' => 'Pengumuman',
            'icon' => 'fa-bullhorn',
        ],
    ];

    protected $fillable = [
        'user_id',
        'title',
        'theme',
        'discussion_text',
        'created_at',
        'updated_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function discussionDetail()
    {
        return $this->hasMany(DiscussionDetail::class);
    }

    public static function themeOptions(): array
    {
        return static::THEME_OPTIONS;
    }

    public function themeLabel(): string
    {
        return static::THEME_OPTIONS[$this->theme]['label'] ?? 'Diskusi';
    }

    public function themeIcon(): string
    {
        return static::THEME_OPTIONS[$this->theme]['icon'] ?? 'fa-comments';
    }
}
