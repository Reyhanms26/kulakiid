<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class KitchenJob extends Model
{
    protected $guarded = []; protected $casts = ['started_at' => 'datetime', 'finished_at' => 'datetime'];
    public function order() { return $this->belongsTo(Order::class); }
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class, 'order_id', 'order_id')->where('kitchen', $this->kitchen); }
    public function getMinutesAttribute() { return ($this->started_at && $this->finished_at) ? round($this->started_at->diffInSeconds($this->finished_at) / 60, 1) : null; }
}
