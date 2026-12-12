<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryPerformance extends Model
{
    protected $table = 'category_performance';

    protected $fillable = ['category_id', 'year', 'return_percent', 'figure_type'];

    protected function casts(): array
    {
        return ['return_percent' => 'decimal:2'];
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
