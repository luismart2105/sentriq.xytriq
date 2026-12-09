<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['portfolio_category_id', 'title', 'description', 'is_published'])]
class PortfolioWork extends Model
{
    protected function casts(): array
    {
        return ['is_published' => 'boolean'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(PortfolioCategory::class, 'portfolio_category_id');
    }

    public function media(): HasMany
    {
        return $this->hasMany(PortfolioMedia::class)->orderBy('id');
    }

    public function cover(): HasOne
    {
        return $this->hasOne(PortfolioMedia::class)->ofMany(['id' => 'min'], function (Builder $query): void {
            $query->where('mime_type', 'like', 'image/%');
        });
    }
}
