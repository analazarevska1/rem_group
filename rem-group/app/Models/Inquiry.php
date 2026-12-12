<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['name', 'email', 'phone', 'service', 'property', 'message', 'locale', 'status', 'notes'];

    public const STATUSES = ['new', 'contacted', 'closed'];

    public function scopeFilter(Builder $query, array $filters): Builder
    {
        if (!empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
        if (!empty($filters['service'])) {
            $query->where('service', $filters['service']);
        }
        if (!empty($filters['search'])) {
            $term = '%' . $filters['search'] . '%';
            $query->where(fn($q) => $q->where('name', 'like', $term)->orWhere('email', 'like', $term));
        }
        return $query;
    }

    public function statusBadgeClass(): string
    {
        return match($this->status) {
            'new'       => 'inv-badge--new',
            'contacted' => 'inv-badge--contacted',
            'closed'    => 'inv-badge--closed',
            default     => 'inv-badge--draft',
        };
    }
}
