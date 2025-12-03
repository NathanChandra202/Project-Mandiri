<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jenis extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jenis';
    protected $primaryKey = 'jenis_id';
    protected $fillable = ['name', 'description'];

    /**
     * 
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function aircrafts()
    {
        return $this->hasMany(Aircraft::class, 'jenis_id', 'jenis_id');
    }
}
