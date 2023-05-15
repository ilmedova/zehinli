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
use Domain\Billings\Models\Billing;
use Domain\Wins\Models\Win;
use Domain\Specialists\Models\UserSpecialistQuestion;
use Domain\City\Models\City;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Permission\Traits\HasRoles;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity as LogActivities;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use CrudTrait;
    use HasRoles;
    use Achiever;
    use LogActivities;



    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $fillable = [
        'name',
        'surname',
        'phone',
        'email',
        'password',
        'league_id',
        'rank_id',
        'city_id',
        'last_otp_id',
        'rank_progress',
        'total_xp',
        'device',
        'avatar',
        'fcm_token',
        'median_xp',
        'has_new_notifications'
    ];

    protected $registerableFields = [
        'name',
        'surname',
        'phone',
        'city_id'
    ];

    protected $updatableFields = [
        'name',
        'surname',
        'city_id'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults();
    }

    public function getRegisterableFields(){
        return $this->registerableFields;
    }

    public function getUpdatableFields(){
        return $this->updatableFields;
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    public function league(): BelongsTo{
        return $this->belongsTo(League::class, 'league_id');
    }

    public function city(): BelongsTo{
        return $this->belongsTo(City::class, 'city_id');
    }


    public function rank(): BelongsTo{
        return $this->belongsTo(Rank::class, 'rank_id');
    }

    public function user_quizzes(): HasMany
    {
        return $this->hasMany(UserQuiz::class, 'user_id', 'id');
    }

    public function user_questions(): HasMany
    {
        return $this->hasMany(UserQuestion::class, 'user_id', 'id');
    }
    public function user_specialist_questions(): HasMany
    {
        return $this->hasMany(UserSpecialistQuestion::class, 'user_id', 'id');
    }

    public function bills(): HasMany
    {
        return $this->hasMany(Billing::class);
    }

    public function wins(): HasMany
    {
        return $this->hasMany(Win::class);
    }

    public function user_notifications(){
        return $this->hasMany(UserNotification::class);
    }

    public function user_quize_appliers():HasMany{
        return $this->hasMany(UserQuizeApply::class);
    }
    public function bonuses(){
        $data['bomba'] = $this['bomba_count'] ?? 0;
        $data['jocker'] = $this['jocker_count'] ?? 0;
        $data['rocket'] = $this['rocket_count'] ?? 0;
        $data['50_50'] = $this['5050_count'] ?? 0;
        $data['audience_help'] = $this['audience_help_count'] ?? 0;
        return $data;
    }


     /*
    |--------------------------------------------------------------------------
    | MUTATORS
    |--------------------------------------------------------------------------
    */

    public function setAvatarAttribute($value)
    {
        $attribute_name = "avatar";
        $disk = "public";
        $destination_path = "/uploads/users";

        $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);
    }

    public static function boot()
    {
        parent::boot();
        static::deleting(function($obj) {
            !is_null($obj->avatar) && \Storage::disk('public')->delete($obj->avatar);
        });
    }
}
