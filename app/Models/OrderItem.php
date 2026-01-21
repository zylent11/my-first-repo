<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    /** @use HasFactory<\Database\Factories\OrderItemFactory> */
    use HasFactory;

    public function order():belongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function book():belongsTo
    {
        return $this->belongsTo(Book::class);
    }
}
