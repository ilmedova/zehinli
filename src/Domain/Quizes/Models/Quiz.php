<?php

namespace Domain\Quizes\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Backpack\CRUD\app\Models\Traits\SpatieTranslatable\HasTranslations;
use Carbon\Carbon;
use Domain\Prizes\Models\Prize;
use Domain\Pricings\Models\Pricing;
use Domain\Users\Models\UserQuiz;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity as LogActivities;

class Quiz extends Model
{
    use CrudTrait;
    use HasTranslations;
    use LogActivities;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'quizes';
    // protected $primaryKey = 'id';
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = [
        'title',
        'day',
        'description',
        'type',
        'from',
        'to',
        'image',
        'status',
        'main_screen',
        'limit_per_day',
        'has_started',
        'has_ended',
        'can_participate',
        'plan_id'
    ];
    // protected $hidden = [];
    // protected $dates = [];
    protected $translatable = [
        'title', 'description'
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
    public function unlimitedQuize(){

        if($this->plan){
            return true;//"unlimited plan exist";
        }return false;//"unlimited plan dont exist";
    } //test this unlimited quize

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function prizes():HasMany{
        return $this->hasMany(Prize::class);
    }

    public function user_quize_appliers():HasMany{
        return $this->hasMany(UserQuizeApply::class);
    }

    public function plan(): BelongsTo
    {
        return $this->belongsTo(Pricing::class, 'plan_id');
    }

    /**
     * Get all of the comments for the Quiz
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function user_quizzes(): HasMany
    {
        return $this->hasMany(UserQuiz::class, 'quiz_id', 'id');
    }

    public function quiz_coins(): HasMany
    {
        return $this->hasMany(QiuzCoin::class, 'quiz_id', 'id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    public function scopeIsActive($query)
    {
        return $query->where('status', 1);
    }

    public function scopeMainscreen($query)
    {
        return $query->where('main_screen', 1);
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('from', [Carbon::now('GMT+5')->startOfWeek(), Carbon::now('GMT+5')->endOfWeek()]);
    }

    public function scopeUserHasNotParticipated($query){
        $user = request()->user();
        $user_quizzes = $user->user_quizzes()->get('quiz_id')->toArray();
        return $query->whereNotIn('id', $user_quizzes);
    }

    public function scopeUserHasParticipated($query){
        $user = request()->user();
        $user_quizzes = $user->user_quizzes()->get('quiz_id')->toArray();
        return $query->whereIn('id', $user_quizzes);
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | MUTATORS
    |--------------------------------------------------------------------------
    */
    public function countAppliers() {

        $count = UserQuizeApply::where('quiz_id', $this->id)->get();

        return count($count);
    }
    public function setImageAttribute($value)
    {
        $attribute_name = "image";
        $disk = "public";
        $destination_path = "/uploads/quizzes";

        $this->uploadFileToDisk($value, $attribute_name, $disk, $destination_path);

    // return $this->attributes[{$attribute_name}]; // uncomment if this is a translatable field
    }

    public static function boot()
    {
        parent::boot();
        static::deleting(function($obj) {
            !is_null($obj->image) && \Storage::disk('public')->delete($obj->image);
        });
    }
}
