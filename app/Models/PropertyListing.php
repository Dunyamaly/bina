<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PropertyListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'agency_id',
        'category_id',
        'title',
        'description',
        'property_type',
        'rooms',
        'area',
        'floor',
        'total_floors',
        'repair_status',
        'price',
        'price_type',
        'city',
        'region',
        'address',
        'metro',
        'map_link',
        'has_furniture',
        'has_internet',
        'has_heating',
        'has_conditioner',
        'has_parking',
        'images',
        'contact_phone',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function agency()
    {
        return $this->belongsTo(Agency::class, 'agency_id');
    }
}
