<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class SendTransaction extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'sender_id',
        'receiver_id', 
        'product_id',
        'dimension',
        'weight',
        'delivery_code',
        'delivery_method',
        'delivery_type',
        'delivery_image',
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

    // Pengirim
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    // Penerima
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }

    // Produk yang dikirim
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Metode pembayaran
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    // Jika nanti ada data refund untuk pengiriman
    public function refund()
    {
        return $this->hasOne(Refund::class);
    }
}
