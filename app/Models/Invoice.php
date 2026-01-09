<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    /**
     * table (opsional, tapi aman)
     */
    protected $table = 'invoices';

    /**
     * fillable
     */
    protected $fillable = [
        'invoice',
        'customer_id',

        'courier',
        'service',
        'cost_courier',
        'weight',

        'name',
        'phone',

        'province',
        'city',

        'address',

        'grand_total',
        'status',
        'snap_token',
    ];

    /**
     * RELATION: Invoice has many Orders
     */
    public function orders()
    {
        return $this->hasMany(Order::class, 'invoice_id');
    }

    /**
     * RELATION: Invoice belongs to Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }
}
