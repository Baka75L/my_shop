<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
   use HasFactory;
   
   protected $table = 'items';
   protected $fillable = [
       'name',
       'description',
       'price',
       'purchase_price',
       'amount',
       'image',
       'category_id',
   ];

   public function stockReceipts(): HasMany
   {
    return $this->hasMany(StockReceipt::class, 'item_id');
   }

    public function sales(): HasMany
    {
     return $this->hasMany(Sale::class, 'item_id');
    }
}
