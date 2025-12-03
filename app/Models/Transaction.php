<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $primaryKey = 'transaction_id';

    protected $fillable = [
        'buyer_id',
        'aircraft_id',
        'message',
        'status',
        'price',
        'cara_bayar_id',
    ];


    //  ngedefinisiin satu transaksi dimilikin sama satu pesawat
    public function aircraft()
    {
        return $this->belongsTo(Aircraft::class, 'aircraft_id', 'aircraft_id');
    }


    //   ngedefinisiin satu transaksi dimilikin oleh satu pembeli .
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id', 'id');
    }

    // ngedefinisiin satu transaksi punya satu CaraBayar
    public function caraBayar()
    {
        return $this->belongsTo(CaraBayar::class, 'cara_bayar_id', 'cara_bayar_id');
    }
}
