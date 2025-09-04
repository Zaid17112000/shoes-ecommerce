<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'user_id',
        'total',
        'status'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function sale_items() {
        return $this->hasMany(SaleItems::class);
    }
}
