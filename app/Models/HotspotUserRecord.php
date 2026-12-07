<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Salinan metadata akun hotspot. MikroTik tetap sumber utama data.
 *
 * @property int $id
 * @property int $created_by
 * @property string $username
 * @property string|null $profile_name
 * @property string|null $limit_uptime
 * @property Carbon|null $valid_until
 * @property string $sync_status
 * @property Carbon|null $last_synced_at
 * @property Carbon|null $created_at
 * @property Carbon|null $updated_at
 */
class HotspotUserRecord extends Model
{
    protected $fillable = [
        'created_by',
        'username',
        'profile_name',
        'limit_uptime',
        'valid_until',
        'sync_status',
        'last_synced_at',
    ];

    protected function casts(): array
    {
        return [
            'valid_until' => 'datetime',
            'last_synced_at' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
