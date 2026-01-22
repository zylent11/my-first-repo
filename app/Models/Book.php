<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Book extends Model
{
    /** @use HasFactory<\Database\Factories\BookFactory> */
    use HasFactory;

    protected $category_id;
    protected $fillable = [
        'title',
        'slug',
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

//    Generate the slug automatically
    protected static function booted(): void
    {
        static::creating(function ($book) {
            $book->slug = Str::slug($book->title);
        });

        static::updating(function ($book) {
            if ($book->isDirty('title')) {
                $book->slug = Str::slug($book->title);
            }
        });

    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

}
