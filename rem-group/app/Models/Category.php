<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['key', 'name_mk', 'name_en', 'active'];

    protected function casts(): array
    {
        return ['active' => 'boolean'];
    }

    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    public function categoryPerformance()
    {
        return $this->hasMany(CategoryPerformance::class);
    }

    public function planAllocations()
    {
        return $this->hasMany(PlanAllocation::class);
    }

    public function getNameAttribute(): string
    {
        return app()->getLocale() === 'mk' ? $this->name_mk : $this->name_en;
    }
}
