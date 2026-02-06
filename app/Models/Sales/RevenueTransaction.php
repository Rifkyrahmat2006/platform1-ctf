<?php

namespace App\Models\Sales;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RevenueTransaction extends Model
{
    use HasFactory;

    protected $table = 'revenue_transactions';

    protected $fillable = [
        'sales_order_id',
        'order_number',
        'product_license_id',
        'revenue_amount',
        'revenue_type',
        'transaction_date',
        'period_start',
        'period_end',
    ];

    protected $casts = [
        'revenue_amount' => 'decimal:2',
        'transaction_date' => 'datetime',
        'period_start' => 'date',
        'period_end' => 'date',
    ];

    /**
     * Get the sales order for this transaction
     */
    public function salesOrder(): BelongsTo
    {
        return $this->belongsTo(SalesOrder::class, 'sales_order_id');
    }

    /**
     * Get the product license for this transaction
     */
    public function productLicense(): BelongsTo
    {
        return $this->belongsTo(ProductLicense::class, 'product_license_id');
    }
}
