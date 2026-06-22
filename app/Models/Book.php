<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    protected $fillable = [
        'title',
        'author',
        'isbn',
        'publication_year',
        'publisher',
        'edition',
        'category',
        'cover_image',
        'number_of_copies',
    ];
}