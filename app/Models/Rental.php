<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rental extends Model
{
    protected $fillable = [
        'user_id',
        'rental_date',
        'due_date',
        'return_date',
        'base_amount',
        'penalty_amount',
        'total_amount',
        'status',
        'rental_days',
        'rejected_at',
    ];

    protected $dates = [
        'rental_date',
        'due_date',
        'return_date',
        'rejected_at',
    ];

    protected $casts = [
        'due_date' => 'datetime',
        'return_date' => 'datetime',
        'rental_date' => 'datetime',
    ];

    public function items()
    {
        return $this->hasMany(RentalItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
}
