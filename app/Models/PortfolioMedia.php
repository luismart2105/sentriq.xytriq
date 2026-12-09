<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['path', 'mime_type'])]
class PortfolioMedia extends Model
{
    protected $table = 'portfolio_media';

    public function work(): BelongsTo
    {
        return $this->belongsTo(PortfolioWork::class, 'portfolio_work_id');
    }

    public function isVideo(): bool
    {
        return str_starts_with($this->mime_type, 'video/');
    }
}
