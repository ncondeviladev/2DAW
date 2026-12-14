<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

use Illuminate\Database\Eloquent\Factories\HasFactory;

#[Fillable([
    'category_id',
    'product',
    'variety',
    'net_weight_g',
    'caliber',
    'origin',
    'batch',
    'packer',
    'product_code',
    'barcode',
    'packaged_at',
    'description',
    'photo_path',
])]
class Label extends Model
{

    use HasFactory;

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'packaged_at' => 'date',
        ];
    }

}