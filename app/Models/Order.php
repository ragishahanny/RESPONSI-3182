<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['invoice_number', 'nama_pembeli', 'alamat', 'no_hp', 'total_harga', 'bukti_transfer', 'status'];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
