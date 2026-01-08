<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Client;
use App\Models\SaleItem;
use App\Models\Installment;

class Sale extends Model
{
    protected $fillable = [
        'client_id',
        'total_price',
        'status',
        'payment_method',
    ];

    public function client() {
        return $this->belongsTo(Client::class);
    }

    public function items() {
        return $this->hasMany(SaleItem::class);
    }

    public function installments() {
        return $this->hasMany(Installment::class);
    }
}
