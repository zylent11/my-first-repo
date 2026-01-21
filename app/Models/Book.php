<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    protected $category_id;
    protected $fillable = [
        'title',
        'description',
        'price',
        'stock',
        'category_id',
        'author_id'
    ];
    public function author(): belongsTo
    {
        return $this->belongsTo(Author::class);
    }

    public function category():belongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function orderItems():hasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
