<?php

namespace Domain\Questions\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Backpack\CRUD\app\Models\Traits\SpatieTranslatable\HasTranslations;
use Domain\Users\Models\UserQuestion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity as LogActivities;

class Question extends Model
{
    use CrudTrait;
    use HasTranslations;
    use LogActivities;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'questions';
    // protected $primaryKey = 'id';
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = [
        'text', 'index', 'type', 'xp', 'category_id', 'seconds'
    ];
    // protected $hidden = [];
    // protected $dates = [];
    protected $translatable = [
        'text'
    ];

    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */
    public function import_excell(){
        return '<a class="btn btn-success text-light btn-link" href="/import-excell" data-toggle="tooltip">
        <span class="la la-file-excel-o"></span>
        Import Excel</a>';
    }

    public function import_csv(){
        return '<a class="btn btn-success text-light btn-link" href="/import-csv" data-toggle="tooltip">
        <span class="la la-file-excel-o"></span>
        Import CSV</a>';
    }

    public function importWithImagedQuestions(){
        return '<a class="btn btn-success text-light btn-link" href="/import" data-toggle="tooltip">
        <span class="la la-file-excel-o"></span>
        Import imaged questions</a>';
    }

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults();
    }

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

    /**
     * Get the category of the Question
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    /**
     * Get all of the comments for the Quiz
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function user_questions(): HasMany
    {
        return $this->hasMany(UserQuestion::class, 'question_id', 'id');
    }

    /**
     * Get all of the variants for the Question
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function variants(): HasMany
    {
        return $this->hasMany(Variant::class);
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */
    public function scopeUserHasNotAnswered($query){
        $user = request()->user();
        $user_questions = $user->user_questions()->get('question_id')->toArray();
        return $query->whereNotIn('id', $user_questions);
    }
    public function scopeUserHasNotAnsweredSpecialist($query){
        $user = request()->user();
        $user_questions = $user->user_specialist_questions()->get('question_id')->toArray();
        return $query->whereNotIn('id', $user_questions);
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
    public function countCorrectAnswer() {

        $count = UserQuestion::where('question_id', $this->id)->where('is_correct_answer', true)->get();

        return count($count);
    }
}
