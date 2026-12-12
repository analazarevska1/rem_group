<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PlanAllocation extends Model
{
    protected $fillable = ['investment_plan_id', 'category_id', 'percent'];

    protected function casts(): array
    {
        return ['percent' => 'decimal:2'];
    }

    public function investmentPlan()
    {
        return $this->belongsTo(InvestmentPlan::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
