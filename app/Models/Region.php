<?php

namespace App\Models;

use App\Enums\RegionType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'type', 'slug'])]
class Region extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => RegionType::class,
        ];
    }

    /** @return HasMany<Hospital, $this> */
    public function hospitals(): HasMany
    {
        return $this->hasMany(Hospital::class);
    }
}
