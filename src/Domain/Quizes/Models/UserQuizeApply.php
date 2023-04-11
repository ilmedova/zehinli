<?php

namespace Domain\Quizes\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserQuizeApply extends Model
{
    use HasFactory;

    protected $table = 'user_quiz_appliers';

    protected $guarded = ['id'];
    protected $fillable = [
        'user_id',
        'quiz_id',
    ];

    public function user(): BelongsTo{
        return $this->belongsTo(User::class, 'user_id');
    }

    public function quize(): BelongsTo{
        return $this->belongsTo(Quize::class, 'quiz_id');
    }

}
