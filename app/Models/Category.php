<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use HasFactory, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'title',
        'code',
        'description',
        'quantity',
        'rating',
        'small_number',
        'big_number',
        'views',
        'price',
        'discount',
        'weight',
        'status',
        'available_from',
        'published_at',
        'delivery_time',
        'last_viewed_at',
        'year_created',
        'type',
        'image_path',
    ];

    /**
     * The attributes that should be cast to native types.
     */
    protected $casts = [
        'status' => 'boolean',
        'available_from' => 'date',
        'published_at' => 'datetime',
        'delivery_time' => 'string',  // simplest
        'last_viewed_at' => 'datetime',
        'year_created' => 'integer',
        'price' => 'decimal:2',
        'discount' => 'float',
        'weight' => 'float',
    ];
}
