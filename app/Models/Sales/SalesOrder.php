<?php

namespace App\Models\Sales;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SalesOrder extends Model
{
    use HasFactory;

    protected $table = 'tm_sales_orders';

    protected $fillable = [
        'order_number',
        'product_license_id',
        'customer_id',
        'customer_name',
        'customer_email',
        'customer_phone',
        'customer_company',
        'status',
        'subtotal',
        'discount_amount',
        'tax_amount',
        'total_amount',
        'notes',
        'completed_at',
    ];

    protected $dates = [
        'activated_at',
        'completed_at',
        'created_at',
        'updated_at',
    ];

    /**
     * Get the customer for this order.
     */
    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    /**
     * Get the  product license for this order.
     */
    public function license()
    {
        return $this->belongsTo(ProductLicense::class, 'product_license_id');
    }

    /**
     * Get revenue transactions for this order.
     */
    public function revenueTransactions()
    {
        return $this->hasMany(RevenueTransaction::class, 'sales_order_id');
    }

    /**
     * Get status badge color.
     */
    public function getStatusBadgeClass()
    {
        return match ($this->status) {
            'pending' => 'warning',
            'running' => 'info',
            'completed' => 'success',
            'cancelled' => 'secondary',
            'overdue' => 'danger',
            default => 'secondary'
        };
    }

    /**
     * Get status label in Indonesian.
     */
    public function getStatusLabel()
    {
        return match ($this->status) {
            'pending' => 'Tertunda',
            'running' => 'Berjalan',
            'completed' => 'Selesai',
            'cancelled' => 'Dibatalkan',
            'overdue' => 'Jatuh Tempo',
            default => 'Unknown'
        };
    }

    /**
     * Get the expiration date of the license
     */
    public function getExpiresAtAttribute()
    {
        if (!$this->activated_at || !$this->license) {
            return null;
        }

        $activatedAt = \Carbon\Carbon::parse($this->activated_at);

        switch ($this->license->license_type_id) {
            case 2: // Monthly
                return $activatedAt->copy()->addMonth();
            case 3: // Yearly
                return $activatedAt->copy()->addYear();
            default:
                if ($this->license->trial_duration) {
                    return $activatedAt->copy()->addDays((int) $this->license->trial_duration);
                }
                return null;
        }
    }
}
