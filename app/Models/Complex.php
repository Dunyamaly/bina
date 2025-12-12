<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complex extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',              // user ilə əlaqə üçün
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
        'features',             // JSON / array üçün
        'image',                // şəkil üçün
    ];

    protected $casts = [
        'features' => 'array',  // JSON array kimi
    ];

    // User ilə əlaqə (bir kompleks bir user-a aiddir)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Metro ilə əlaqə (çoxdan-çox əlaqə)
    public function metros()
    {
        return $this->belongsToMany(Metro::class, 'complex_metro');
    }
}
