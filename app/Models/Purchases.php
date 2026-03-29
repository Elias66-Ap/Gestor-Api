<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Purchases extends Model
{
    protected $table = 'purchases';
    protected $fillable = [
        'id',
        'id_user',
        'id_client',
        'purchase_date',
        'total_items',
        'total_expenses',
        'total_final',
        'amount_deposited',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'id_user');
    }

    public function client(){
        return $this->belongsTo(Client::class, 'id_client');
    }

    public function items()
    {
        return $this->hasMany(PurchasesItems::class, 'purchase_id');
    }
}
