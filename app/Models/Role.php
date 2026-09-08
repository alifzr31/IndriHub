<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Spatie\Permission\Models\Role as SpatieRole;

use App\Traits\Sortable;

class Role extends SpatieRole
{
    use HasUuids, Sortable;

    public function getNameAttribute($value)
    {
        if ($value == null) {
            return null;
        }

        return ucwords($value);
    }

    public function setNameAttribute($value)
    {
        if ($value === null) {
            $this->attributes['name'] = null;
            return;
        }

        $this->attributes['name'] = strtolower($value);
    }
}
