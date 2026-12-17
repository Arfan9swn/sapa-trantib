<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

#[Fillable(['actor_user_id', 'action', 'entity_type', 'entity_id', 'details', 'ip_address', 'user_agent'])]
class SystemLog extends Model
{
    use HasFactory;

    protected $primaryKey = 'log_id';

    protected $table = 'system_logs';

    public $timestamps = true;

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'details' => 'array',
        ];
    }

    /**
     * Catat satu peristiwa sistem ke dalam system_logs.
     * actor_user_id diambil dari session ('auth_user_id') apabila tidak diberikan.
     */
    public static function record(
        string $action,
        ?string $entityType = null,
        ?int $entityId = null,
        array $details = [],
        ?int $actorUserId = null
    ): self {
        return self::create([
            'actor_user_id' => $actorUserId ?? session('auth_user_id'),
            'action'        => $action,
            'entity_type'   => $entityType,
            'entity_id'     => $entityId,
            'details'       => $details,
            'ip_address'    => request()->ip(),
            'user_agent'    => request()->userAgent(),
            'created_at'    => Carbon::now(),
        ]);
    }

    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id', 'user_id');
    }
}
