<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Drama extends Model
{
    protected $fillable = ['user_id', 'content', 'badge', 'stars', 'fire'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getTimeAgoAttribute(): string
    {
        return $this->created_at->diffForHumans(null, true, true);
    }
}