<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agency extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'description',
        'logo',
    ];

    // Agentlik -> Elanlar
    public function listings()
    {
        return $this->hasMany(PropertyListing::class, 'agency_id');
    }

    // Agentlik sahibi (User)
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
