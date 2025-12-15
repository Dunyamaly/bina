<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\PropertyListing;

class Complex extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'description',
        'address',
        'mobile1',
        'mobile2',
        'mobile3',
        'credit_conditions',
        'block_count',
        'floor_count',
        'iframe',
        'starting_price',
        'starting_area',
        'delivery_status',
        'builder',
        'features',
        'image',
    ];

    protected $casts = [
        'features' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function metros()
    {
        return $this->belongsToMany(Metro::class, 'complex_metro');
    }

    public function properties()
    {
        return $this->hasMany(PropertyListing::class, 'complex_id');
    }
}
