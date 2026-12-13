<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class ActivityLog extends Model
{
    protected $guarded = [];
    /** Jangan pernah mengirim password/token/secret ke parameter ini. */
    public static function record(string $action, ?string $object = null, ?string $summary = null, ?User $user = null): void
    {
        $u = $user ?? auth()->user();
        static::create(['user_id' => $u?->id, 'user_name' => $u?->name ?? '-', 'role' => $u?->role, 'action' => $action, 'object' => $object, 'summary' => $summary]);
    }
}
