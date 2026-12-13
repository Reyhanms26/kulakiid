<?php
namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $guarded = [];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed', 'is_active' => 'boolean'];
    const ROLES = ['kasir' => 'Kasir', 'koki' => 'Koki', 'manager' => 'Manager/Owner', 'superadmin' => 'Superadmin'];
    public function getRoleLabelAttribute() { return self::ROLES[$this->role]; }
    protected ?bool $offCache = null;
    /** Shift hari ini: jadwal Superadmin jika ada, jika tidak shift bawaan akun. */
    public function currentShift(): ?string
    {
        return ShiftAssignment::where('user_id', $this->id)->whereDate('date', today())->value('shift') ?? $this->shift;
    }
    /** Kasir/Koki di luar jam shiftnya (Pagi 11.00-17.00, Sore 17.00-23.00 WIB) => read-only. */
    public function isOffShift(): bool
    {
        if (!in_array($this->role, ['kasir', 'koki'])) return false;
        if ($this->offCache !== null) return $this->offCache;
        $h = now()->hour; $s = $this->currentShift();
        $on = $s === 'pagi' ? ($h >= 11 && $h < 17) : ($s === 'sore' ? ($h >= 17 && $h < 23) : false);
        return $this->offCache = !$on;
    }
    public function homeRoute(): string
    {
        return match ($this->role) { 'kasir' => 'kasir.order', 'koki' => 'koki.queue', default => 'dashboard' };
    }
}
