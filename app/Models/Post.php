<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Class Post
 *
 * @property  int $id  primary key
 * @property  string $title  post title 255 symbols
 * @property  string $text  post text 500 symbols
 * @property  int $user_id  post's author id
 * @property  int $like_count  post's like amount
 */
class Post extends Model
{
    use HasFactory;
    protected $fillable = [
        'title',
        'text',
        'user_id',
        'like_count',
    ];
    protected $casts = [
        'created_at' => 'datetime:Y-m-d H:i',
    ];

    function AuthAttribute(): Attribute{
return Attribute::make(
        get: fn ($value, $attributes) => $attributes['created_at']->format('H:i d, M Y'),
    );
    }
    function user(): BelongsTo{
        return $this->belongsTo(User::class);

    }
}
