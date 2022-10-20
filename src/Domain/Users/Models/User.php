<?php

namespace Domain\Users\Models;

use Assada\Achievements\Achiever;
use Domain\Leagues\Models\League;
use Domain\Ranks\Models\Rank;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;


/**
 * @OA\Schema(
 *   schema="USER",
 *   @OA\Property(property="id", type="string", example="1"),
 *   @OA\Property(property="name", type="string", example="Mahri"),
 *   @OA\Property(property="surname", type="string", example="Ilmedova"),
 *   @OA\Property(property="phone", type="string", example="2553499"),
 *   @OA\Property(property="email", type="string", example="ilmedovamahri@gmail.com"),
 *   @OA\Property(property="rank_progress", type="integer", example="560"),
 *   @OA\Property(property="current_xp", type="integer", example="100"),
 *   @OA\Property(property="total_xp", type="integer", example="1230"),
 *   @OA\Property(property="device", type="string", example="android"),
 *   @OA\Property(property="token", type="string", example="2|wtYTFWDbhfsfeufgdvvuYBCGYdvdEFYGFyfrvfgahbfu", description="token of user, is null all the time except confirm-otp request is done, only confirm-otp request gives token"),
 *   @OA\Property(property="rank", type="object", example="name: 'Mugallym', badge: '/uploads/hello.png', threshold:'1000'"),
 *   @OA\Property(property="league", type="object", example="name: '1'")
 * )
 */

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use CrudTrait;
    use HasRoles;
    use Achiever;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'surname',
        'phone',
        'email',
        'password',
        'league_id',
        'rank_id',
        'last_otp_id',
        'rank_progress',
        'total_xp',
        'device',
        'avatar'
    ];

    protected $registerableFields = [
        'name',
        'surname',
        'phone',
    ];

    protected $updatableFields = [
        'name',
        'surname',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function getRegisterableFields(){
        return $this->requestFields;
    }

    public function getUpdatableFields(){
        return $this->updatableFields;
    }


    /**
     * Get the league of user
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function league(): BelongsTo{
        return $this->belongsTo(League::class, 'league_id');
    }



    /**
     * Get the current rank of user
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function rank(): BelongsTo{
        return $this->belongsTo(Rank::class, 'rank_id');
    }



    /**
     * The roles that belong to the User
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function user_quizzes(): HasMany
    {
        return $this->hasMany(UserQuiz::class, 'user_id', 'id');
    }



    public function setAvatarAttribute($value)
    {
        $attribute_name = "avatar";
        $disk = "public";
        $destination_path = "/uploads/users";

        $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);

    // return $this->attributes[{$attribute_name}]; // uncomment if this is a translatable field
    }

    public static function boot()
    {
        parent::boot();
        static::deleting(function($obj) {
            !is_null($obj->avatar) && \Storage::disk('public')->delete($obj->avatar);
        });
    }
}
