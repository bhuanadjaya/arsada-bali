<?php

namespace App\Models;

use App\Enums\BoardDivisionKind;
use App\Enums\BoardPosition;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['board_period_id', 'name', 'kind', 'sort_order'])]
class BoardDivision extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'kind' => BoardDivisionKind::class,
            'sort_order' => 'integer',
        ];
    }

    /** @return BelongsTo<BoardPeriod, $this> */
    public function period(): BelongsTo
    {
        return $this->belongsTo(BoardPeriod::class, 'board_period_id');
    }

    /** @return HasMany<BoardMember, $this> */
    public function members(): HasMany
    {
        return $this->hasMany(BoardMember::class)->orderBy('sort_order')->orderBy('id');
    }

    public function coordinator(): ?BoardMember
    {
        return $this->members->firstWhere('position', BoardPosition::Koordinator);
    }
}
