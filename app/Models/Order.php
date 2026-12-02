<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'phone', 'address', 'city', 'preferred_date',
        'preferred_time', 'payment_method', 'total', 'items', 'status', 'tryton_sale_id'
    ];
    protected $casts = ['items' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}