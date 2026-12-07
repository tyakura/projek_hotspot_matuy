<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Catatan tindakan administrator (FR-14).
 *
 * @property int $id
 * @property int $admin_id
 * @property string $action
 * @property string|null $target_username
 * @property string|null $description
 * @property string $result
 * @property Carbon|null $created_at
 */
class AdminActionLog extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'admin_id',
        'action',
        'target_username',
        'description',
        'result',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    /**
     * Catat tindakan admin. Tidak pernah menyimpan password atau kredensial.
     */
    public static function record(
        int $adminId,
        string $action,
        ?string $targetUsername = null,
        ?string $description = null,
        string $result = 'success',
    ): self {
        return static::create([
            'admin_id' => $adminId,
            'action' => $action,
            'target_username' => $targetUsername,
            'description' => $description,
            'result' => $result,
        ]);
    }
}
