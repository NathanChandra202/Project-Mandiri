<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Aircraft extends Model
{
    use HasFactory, SoftDeletes;

    
    protected $table = 'aircraft';

    protected $primaryKey = 'aircraft_id';

    protected $fillable = [
        'name', 'type', 'year', 'hours_flown', 'price', 'location',
        'image_url', 'seller_id', 'jenis_id'
    ];

    public function jenis()
    {
        return $this->belongsTo(Jenis::class, 'jenis_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
