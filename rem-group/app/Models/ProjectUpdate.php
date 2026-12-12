<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProjectUpdate extends Model
{
    protected $fillable = ['project_id', 'date', 'text_mk', 'text_en'];

    protected function casts(): array
    {
        return ['date' => 'date'];
    }

    public function project()
    {
        return $this->belongsTo(Project::class);
    }

    public function getTextAttribute(): string
    {
        return app()->getLocale() === 'mk' ? $this->text_mk : $this->text_en;
    }
}
