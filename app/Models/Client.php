<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Sale;

class Client extends Model
{
    protected $fillable = [
        'name',
        'email',
        'cpf_cnpj',
        'phone',
        'active',
    ];

    public function sales() {
        return $this->hasMany(Sale::class);
    }
}
