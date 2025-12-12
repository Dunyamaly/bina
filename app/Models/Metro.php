<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Metro extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function complexes()
    {
        return $this->belongsToMany(Complex::class, 'complex_metro');
    }
}
