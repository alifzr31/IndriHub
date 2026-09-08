<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait Sortable
{
    /**
     * Scope a query to sort based on allowed fields.
     *
     * @param Builder $query
     * @param string|null $sortField
     * @param string|null $sortDirection
     * @param array $allowedSortFields
     * @param string $defaultSortField
     * @param string $defaultSortDirection
     * @return Builder
     */
    public function scopeSortable(
        Builder $query,
        ?string $sortField,
        ?string $sortDirection,
        array $allowedSortFields = [],
        string $defaultSortField = 'created_at',
        string $defaultSortDirection = 'desc'
    ): Builder {
        $sortDirection = strtolower($sortDirection) === 'asc' ? 'asc' : 'desc';

        if ($sortField && in_array($sortField, $allowedSortFields)) {
            return $query->orderBy($sortField, $sortDirection);
        }

        return $query->orderBy($defaultSortField, $defaultSortDirection);
    }
}
