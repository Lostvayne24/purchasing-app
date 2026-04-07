<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PurchaseOrderHeader extends Model
{
    protected $table = 'purchase_order_headers';
    protected $primaryKey = 'doc_id';
    public $incrementing = false;

    protected $fillable = [
        'doc_id',
        'doc_type',
        'doc_no',
        'doc_date',
        'doc_total',
        'cust_id',
    ];

    protected $casts = [
        'doc_date' => 'date',
        'doc_total' => 'decimal:2',
    ];

    public function customer()
    {
        return $this->belongsTo(MasterCustomer::class, 'cust_id', 'cust_id');
    }

    public function details()
    {
        return $this->hasMany(PurchaseOrderDetail::class, 'doc_id', 'doc_id');
    }

    public function recalculateTotal()
    {
        $this->doc_total = $this->details()->sum('trans_total');
        $this->save();
    }


    public static function generateDocNo($date): string
    {
        $parsedDate = \Carbon\Carbon::parse($date);
        $month = $parsedDate->month;
        $year = $parsedDate->year;

        $count = self::whereYear('doc_date', $year)
            ->whereMonth('doc_date', $month)
            ->count();

        $nextNumber = str_pad($count + 1, 3, '0', STR_PAD_LEFT);

        return $nextNumber . '/PO/MAI/' . $month . '/' . $year;
    }
}
