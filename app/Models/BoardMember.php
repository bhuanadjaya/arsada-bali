<?php

namespace App\Models;

use App\Enums\BoardPosition;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable(['board_division_id', 'name', 'position', 'photo_path', 'sort_order'])]
class BoardMember extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'position' => BoardPosition::class,
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<BoardDivision, $this> */
    public function division(): BelongsTo
    {
        return $this->belongsTo(BoardDivision::class, 'board_division_id');
    }

    protected function photoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->photo_path
            ? Storage::disk('public')->url($this->photo_path)
            : null);
    }
}
