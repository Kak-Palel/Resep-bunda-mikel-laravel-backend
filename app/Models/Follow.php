<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['followed_id', 'following_id'])]
class Follow extends Model
{
    public function followed(): BelongsTo
    {
        return $this->belongsTo(User::class, "id", "user_id");
    }

    public function following(): BelongsTo
    {
        return $this->belongsTo(User::class, "id", "user_id");
    }
}
