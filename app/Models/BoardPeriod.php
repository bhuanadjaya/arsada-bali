<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'decree_number', 'decree_date', 'decree_file_path', 'is_current'])]
class BoardPeriod extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'decree_date' => 'date',
            'is_current' => 'boolean',
        ];
    }

    /** @return HasMany<BoardDivision, $this> */
    public function divisions(): HasMany
    {
        return $this->hasMany(BoardDivision::class)->orderBy('sort_order')->orderBy('id');
    }

    /** @param Builder<BoardPeriod> $query */
    public function scopeCurrent(Builder $query): void
    {
        $query->where('is_current', true);
    }

    protected function decreeFileUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->decree_file_path
            ? Storage::disk('public')->url($this->decree_file_path)
            : null);
    }

    /** Mark this period as the only current one. */
    public function makeCurrent(): void
    {
        static::query()->whereKeyNot($this->getKey())->update(['is_current' => false]);
        $this->forceFill(['is_current' => true])->save();
    }
}
