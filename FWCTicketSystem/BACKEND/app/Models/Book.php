<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Book extends Model
{
    protected $table = "books";
    protected $fillable = [
        'title',
        'slug',
        'author',
        'year',
        'stock',
    ];

    public $timestamps = true;

    public function categories() {
        return $this->belongsToMany(Category::class, 'book_category');
    }
    public function loanItems() {
        return $this->hasMany(LoanItems::class);
    }
}
