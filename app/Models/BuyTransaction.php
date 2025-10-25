<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BuyTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        // Dari model lama
        'user_id',
        'amount',
        'status',

        // Dari ERD
        'buyer_id',
        'traveler_id',
        'product_id',
        'quantity',
        'total_price',
        'payment_method_id',
        'payment_proof',
        'payment_status',
    ];

    protected $dates = ['deleted_at'];

    /**
     * ====================
     * Relasi
     * ====================
     */

    // Versi lama: transaksi milik user
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Versi ERD: pembeli
    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    // Traveler yang membawa barang
    public function traveler()
    {
        return $this->belongsTo(User::class, 'traveler_id');
    }

    // Produk yang dibeli
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Metode pembayaran
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    // Jika ada pengajuan refund
    public function refund()
    {
        return $this->hasOne(Refund::class);
    }
}
