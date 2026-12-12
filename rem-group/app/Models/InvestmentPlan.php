<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvestmentPlan extends Model
{
    protected $fillable = ['user_id', 'total_capital', 'status', 'confirmed_at', 'admin_note'];

    protected function casts(): array
    {
        return [
            'total_capital' => 'decimal:2',
            'confirmed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function planAllocations()
    {
        return $this->hasMany(PlanAllocation::class)->with('category');
    }
}
