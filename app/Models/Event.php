<?php

namespace App\Models;

use App\Enums\EventStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

#[Fillable(['title', 'slug', 'description', 'starts_at', 'ends_at', 'location', 'status', 'cover_image_path'])]
class Event extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'status' => EventStatus::class,
        ];
    }

    /** Upcoming first (soonest on top), then finished events (latest on top). @param Builder<Event> $query */
    public function scopeTimeline(Builder $query): void
    {
        $query->orderByRaw('case when status = ? then 0 else 1 end', [EventStatus::Upcoming->value])
            ->orderByRaw('case when status = ? then starts_at end asc', [EventStatus::Upcoming->value])
            ->orderByDesc('starts_at');
    }

    public function isDone(): bool
    {
        return $this->status === EventStatus::Done;
    }

    protected function coverUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->cover_image_path
            ? Storage::disk('public')->url($this->cover_image_path)
            : null);
    }
}
