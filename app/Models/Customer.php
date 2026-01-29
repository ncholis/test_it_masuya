<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'code',
        'name',
        'address_full',
        'province',
        'city',
        'district',
        'subdistrict',
        'postal_code',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }
}
