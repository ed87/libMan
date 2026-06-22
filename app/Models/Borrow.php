<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Borrow extends Model
{
    protected $fillable = [
        'member_id',
        'isbn',
        'borrow_date',
        'due_date',
        'status',
    ];

    // Explicit date mutators for easier carbon conversions inside blade layout sheets
    protected $casts = [
        'borrow_date' => 'datetime',
        'due_date'    => 'datetime',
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