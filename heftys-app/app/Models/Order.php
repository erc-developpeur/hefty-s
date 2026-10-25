<?php

namespace App\Models;

use App\Enums\OrderStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable([
    'user_id', 'reference', 'customer_name', 'customer_email', 'customer_phone',
    'mode', 'address', 'pickup_time', 'note', 'total', 'status',
])]
class Order extends Model
{
    protected function casts(): array
    {
        return [
            'total' => 'integer',
            'status' => OrderStatus::class,
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getRouteKeyName(): string
    {
        return 'reference';
    }

    // Génère une référence lisible du type HF-7K2QXA
    public static function generateReference(): string
    {
        do {
            $reference = 'HF-'.Str::upper(Str::random(6));
        } while (self::where('reference', $reference)->exists());

        return $reference;
    }
}
