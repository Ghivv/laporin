<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['user_id', 'category_id', 'title', 'location', 'description', 'photo', 'status', 'admin_note'])]
class Complaint extends Model
{
    public const STATUS_MENUNGGU = 'Menunggu';

    public const STATUS_DIPROSES = 'Diproses';

    public const STATUS_SELESAI = 'Selesai';

    public const STATUS_DITOLAK = 'Ditolak';

    /**
     * @var array<int, string>
     */
    public const STATUSES = [
        self::STATUS_MENUNGGU,
        self::STATUS_DIPROSES,
        self::STATUS_SELESAI,
        self::STATUS_DITOLAK,
    ];

    /**
     * @var array<string, array<int, string>>
     */
    public const ALLOWED_TRANSITIONS = [
        self::STATUS_MENUNGGU => [self::STATUS_DIPROSES, self::STATUS_DITOLAK],
        self::STATUS_DIPROSES => [self::STATUS_SELESAI, self::STATUS_DITOLAK],
        self::STATUS_SELESAI => [],
        self::STATUS_DITOLAK => [],
    ];

    /**
     * @var array<string, string>
     */
    protected $attributes = [
        'status' => self::STATUS_MENUNGGU,
    ];

    /**
     * Get the user who submitted this complaint.
     *
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the category of this complaint.
     *
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get the statuses this complaint may transition into.
     *
     * @return array<int, string>
     */
    public function allowedNextStatuses(): array
    {
        return self::ALLOWED_TRANSITIONS[$this->status] ?? [];
    }

    public function canTransitionTo(string $newStatus): bool
    {
        return in_array($newStatus, $this->allowedNextStatuses(), true);
    }

    public function isFinalStatus(): bool
    {
        return $this->allowedNextStatuses() === [];
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU => 'bg-warning text-dark',
            self::STATUS_DIPROSES => 'bg-primary',
            self::STATUS_SELESAI => 'bg-success',
            self::STATUS_DITOLAK => 'bg-danger',
            default => 'bg-secondary',
        };
    }
}
