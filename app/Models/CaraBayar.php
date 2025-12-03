<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CaraBayar extends Model
{
    use HasFactory;

    protected $primaryKey = 'cara_bayar_id';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'method',
        'description',
    ];

    // satu CaraBayar bisa dipake di banyak transaksi
    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'cara_bayar_id', 'cara_bayar_id');
    }
}
