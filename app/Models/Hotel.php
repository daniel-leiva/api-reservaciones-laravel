<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    use HasFactory;
    public $timestamps = false;

    public function habitaciones(){
        return $this->hasMany('App\Models\Habitacion', 'hotel', 'id');
    }

    public function imagenes(){
        return $this->hasMany('App\Models\ImagenHotel', 'hotel', 'id');
    }
}
