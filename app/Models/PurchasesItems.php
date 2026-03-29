<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchasesItems extends Model
{
    protected $table = 'purchases_items';
    protected $fillable = [
        'id',
        'purchase_id',
        'name_fruit',
        'planned_box',
        'planned_price',
        'planned_weight',
        'final_boxes',
        'final_price',
        'final_weight',
        'subtotal'
    ];

    public function compra()
    {
        return $this->belongsTo(Purchases::class, 'purchase_id');
    }
    
    public function gastosExtras()
    {
        return $this->hasMany(Expenses::class, 'purchase_item_id');
    }
}
