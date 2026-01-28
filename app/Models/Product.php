<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = ['user_id', 'name', 'type', 'stock'];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }
    public function stockMovements()
    {
        return $this->hasMany(StockMovement::class);
    }

}
