<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hotel extends Model
{
    protected $table = 'hotels';
    protected $primaryKey = 'hotel_id';
    protected $fillable = [
        'name',
        'email',
        'address',
        'option',
        'hotel_status',

    ];
}
