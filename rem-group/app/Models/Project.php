<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'category_id', 'title_mk', 'title_en', 'location', 'status',
        'invested_amount', 'target_value', 'target_return_percent',
        'progress_percent', 'image_path', 'description_mk', 'description_en',
    ];

    protected function casts(): array
    {
        return [
            'invested_amount' => 'decimal:2',
            'target_value' => 'decimal:2',
            'target_return_percent' => 'decimal:2',
            'progress_percent' => 'decimal:2',
        ];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function projectUpdates()
    {
        return $this->hasMany(ProjectUpdate::class)->orderBy('date', 'desc');
    }

    public function getTitleAttribute(): string
    {
        return app()->getLocale() === 'mk' ? $this->title_mk : $this->title_en;
    }

    public function getDescriptionAttribute(): string
    {
        return app()->getLocale() === 'mk' ? $this->description_mk : $this->description_en;
    }
}
