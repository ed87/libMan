<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    protected $fillable = [
        'member_id',
        'isbn',
        'queue_position',
        'status',
        'reserved_at',
        'notified_at',
        'fulfilled_at',
    ];

    protected $casts = [
        'reserved_at'  => 'datetime',
        'notified_at'  => 'datetime',
        'fulfilled_at' => 'datetime',
    ];

    public function book()
    {
        return $this->belongsTo(Book::class, 'isbn', 'isbn');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'member_id', 'member_id');
    }
}