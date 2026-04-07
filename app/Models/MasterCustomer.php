<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MasterCustomer extends Model
{
    protected $table = 'master_customers';
    protected $primaryKey = 'cust_id';

    protected $fillable = [
        'cust_name',
        'cust_address',
        'cust_city',
        'cust_npwp',
        'cust_phone',
    ];

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrderHeader::class, 'cust_id', 'cust_id');
    }
}
