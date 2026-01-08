<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sale;

class Installment extends Model
{
    protected $fillable = [
        'sale_id',
        'number',
        'amount',
        'due_date',
        'paid_date',
    ];

    public function sale() {
        return $this->belongsTo(Sale::class);
    }
}
