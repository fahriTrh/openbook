<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'author',
        'description',
        'category_id',
        'uploader_id',
        'file_path',
        'file_name',
        'file_type',
        'file_size',
        'cover_image_path',
        'isbn',
        'publisher',
        'publish_year',
        'pages',
        'language',
        'download_count',
        'view_count',
        'rating',
        'review_count',
        'status',
        'rejection_reason',
        'approved_at',
        'approved_by',
        'is_featured',
        'is_popular',
    ];

    protected $casts = [
        'publish_year' => 'integer',
        'pages' => 'integer',
        'file_size' => 'integer',
        'download_count' => 'integer',
        'view_count' => 'integer',
        'rating' => 'decimal:2',
        'review_count' => 'integer',
        'is_featured' => 'boolean',
        'is_popular' => 'boolean',
        'approved_at' => 'datetime',
    ];

    /**
     * Relasi dengan Category
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Relasi dengan User (uploader)
     */
    public function uploader()
    {
        return $this->belongsTo(User::class, 'uploader_id');
    }

    /**
     * Relasi dengan User (approver)
     */
    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName()
    {
        return 'slug';
    }
}
