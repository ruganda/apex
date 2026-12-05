<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    protected $fillable = ['receipt_number', 'invoice_id', 'amount', 'method', 'reference', 'paid_at', 'proof_path', 'notes', 'recorded_by'];

    protected function casts(): array
    {
        return ['method' => PaymentMethod::class, 'paid_at' => 'date', 'amount' => 'integer'];
    }

    public function getRouteKeyName(): string
    {
        return 'receipt_number';
    }

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
