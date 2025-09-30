<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barbershop extends Model
{
    protected $fillable = ['Name', 'Location', 'Description'];
    /** @use HasFactory<\Database\Factories\BarbershopFactory> */
    use HasFactory;
    public function barbers()
    {
        return $this->hasMany(Barber::class);
    }
}
