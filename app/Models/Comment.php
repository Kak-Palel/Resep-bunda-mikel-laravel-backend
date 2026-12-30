<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['recipe_id', 'user_id', 'content'])]
class Comment extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, "id", "user_id");
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class, "id", "recipe_id");
    }
}
