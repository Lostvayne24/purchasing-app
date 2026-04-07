<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderDetail extends Model
{
    protected $table = 'purchase_order_details';
    protected $primaryKey = 'trans_id';

    protected $fillable = [
        'doc_id',
        'trans_idx',
        'trans_price',
        'trans_qty',
        'trans_remark',
        'trans_total',
    ];

    protected $casts = [
        'trans_price' => 'decimal:2',
        'trans_total' => 'decimal:2',
    ];

    public function header()
    {
        return $this->belongsTo(PurchaseOrderHeader::class, 'doc_id', 'doc_id');
    }

    protected static function booted()
    {
        static::saving(function ($detail) {
            $detail->trans_total = $detail->trans_price * $detail->trans_qty;
        });

        static::saved(function ($detail) {
            $detail->header->recalculateTotal();
        });

        static::deleted(function ($detail) {
            $detail->header->recalculateTotal();
        });
    }
}
