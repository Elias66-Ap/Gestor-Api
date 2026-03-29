<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Expenses extends Model
{
    protected $table = 'expenses';
    protected $fillable = [
        'id',
        'purchase_id',
        'type',
        'description',
        'amount'
    ];

    public function gastoExtra()
    {
        return $this->belongsTo(Purchases::class, 'purchase_id');
    }
}
