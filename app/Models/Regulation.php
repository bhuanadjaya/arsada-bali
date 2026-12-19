<?php

namespace App\Models;

use App\Enums\RegulationType;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['title', 'type', 'number', 'year', 'file_path'])]
class Regulation extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'type' => RegulationType::class,
            'year' => 'integer',
        ];
    }
}
