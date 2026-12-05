<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
 protected $table = "loans";
 protected $fillable = [
    'code',
    'user_id',
    'status',
    'loan_days',
    'borrowed_at',
    'due_at',
    'returned_at',
    'fine',
 ];

 protected function casts(): array
 {
    return [
        'borrowed_at'   => 'datetime:Y-m-d H:i:s',
        'due_at'        => 'datetime:Y-m-d H:i:s',
        'returned_at'   => 'datetime:Y-m-d H:i:s',
    ];
 }
 public function user(){
    return $this->belongsTo(User::class);
 }
 public function items(){
    return $this->hasMany(LoanItems::class);
 }

 public $timestamps = true;
}
