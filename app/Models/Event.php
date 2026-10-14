<?php

namespace App\Models;

use App\Enums\EventStatus;
use App\Enums\EventType;
use Database\Factories\EventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Facades\DB;
use LogicException;

/**
 * @property int $id
 * @property EventStatus $status
 * @property EventType $type
 * @property array<string, mixed> $details
 * @property string $actor_type
 * @property int $actor_id
 * @property string $target_type
 * @property int $target_id
 * @property int|null $task_id
 * @property int|null $approver_id
 * @property-read Model|null $actor
 * @property-read Model|null $target
 */
#[Fillable([
    'status',
    'type',
    'details',
    'actor_type',
    'actor_id',
    'target_type',
    'target_id',
    'task_id',
    'approver_id',
])]
class Event extends Model
{
    /** @use HasFactory<EventFactory> */
    use HasFactory;

    /**
     * @var array<string, mixed>
     */
    protected $attributes = [
        'details' => '[]',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => EventStatus::class,
            'type' => EventType::class,
            'details' => 'array',
        ];
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function actor(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return MorphTo<Model, $this>
     */
    public function target(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * @return BelongsTo<Task, $this>
     */
    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }

    /**
     * @return BelongsTo<Admin, $this>
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'approver_id');
    }

    /**
     * @return array<string, mixed>
     */
    public static function attackAttributes(int $playerId, int $taskId): array
    {
        $task = Task::query()->with('activity')->findOrFail($taskId);

        return [
            'status' => EventStatus::Pending,
            'type' => EventType::Attack,
            'actor_type' => Player::class,
            'actor_id' => $playerId,
            'target_type' => Territory::class,
            'target_id' => $task->activity->territory_id,
            'task_id' => $task->id,
            'details' => [],
            'approver_id' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function captureAttributes(int $playerId, int $territoryId): array
    {
        return [
            'status' => EventStatus::Pending,
            'type' => EventType::Capture,
            'actor_type' => Player::class,
            'actor_id' => $playerId,
            'target_type' => Territory::class,
            'target_id' => $territoryId,
            'task_id' => null,
            'details' => [],
            'approver_id' => null,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function pointsAttributes(int $teamId, int $delta, string $reason): array
    {
        return [
            'status' => EventStatus::Complete,
            'type' => EventType::Points,
            'actor_type' => Team::class,
            'actor_id' => $teamId,
            'target_type' => Team::class,
            'target_id' => $teamId,
            'task_id' => null,
            'details' => [
                'delta' => $delta,
                'reason' => $reason,
            ],
            'approver_id' => null,
        ];
    }

    public function approve(Admin $admin): bool
    {
        if ($this->type === EventType::Points) {
            throw new LogicException('Points events cannot be approved.');
        }

        if ($this->status !== EventStatus::Pending) {
            return false;
        }

        return DB::transaction(function () use ($admin): bool {
            if ($this->type === EventType::Attack) {
                $this->status = EventStatus::Complete;
                $this->approver()->associate($admin);
                $this->save();

                return true;
            }

            $target = $this->target()->first();

            if (! $target instanceof Territory) {
                return false;
            }

            $target->refresh();

            if ($target->current_hitpoints !== 0) {
                return false;
            }

            $actor = $this->actor()->first();

            if (! $actor instanceof Player) {
                return false;
            }

            $actor->refresh();

            $target->captured_by_team_id = $actor->team_id;
            $target->captured_at = now();
            $target->current_hitpoints = $target->base_hitpoints;
            $target->save();

            $this->status = EventStatus::Complete;
            $this->approver()->associate($admin);
            $this->save();

            return true;
        });
    }

    public function cancel(): void
    {
        if ($this->status !== EventStatus::Pending) {
            return;
        }

        $this->status = EventStatus::Cancelled;
        $this->approver_id = null;
        $this->save();
    }

    public function applyPointsDelta(): void
    {
        if ($this->type !== EventType::Points || $this->status !== EventStatus::Complete) {
            throw new LogicException('Points can only be applied to a complete points event.');
        }

        $team = $this->actor()->first();

        if (! $team instanceof Team) {
            throw new LogicException('Points events must be acted by a team.');
        }

        $team->refresh();

        $delta = (int) ($this->details['delta'] ?? 0);
        $team->points = max(0, $team->points + $delta);
        $team->save();
    }
}
