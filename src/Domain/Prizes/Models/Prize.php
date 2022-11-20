<?php

namespace Domain\Prizes\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Backpack\CRUD\app\Models\Traits\SpatieTranslatable\HasTranslations;
use Domain\Quizes\Models\Quiz;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Activitylog\LogOptions;
use Spatie\Activitylog\Traits\LogsActivity as LogActivities;

/**
 * @OA\Schema(
 *   schema="PRIZE",
 *   @OA\Property(property="id", type="string", example="1"),
 *   @OA\Property(property="quiz_id", type="string", example="1"),
 *   @OA\Property(property="title", type="string", example="Toyota Corolla"),
 *   @OA\Property(property="image", type="string", example="uploads/prizes/toyota.png"),
 *   @OA\Property(property="amount", type="integer", example="2"),
 *   @OA\Property(property="type", type="string", example="Hepdaning bayragy"),
 *   @OA\Property(property="main_screen", type="boolean", example="1"),
 * )
 */
class Prize extends Model
{
    use HasTranslations;
    use CrudTrait;
    use LogActivities;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'prizes';
    // protected $primaryKey = 'id';
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = [
        'quiz_id', 'title', 'image', 'amount', 'type', 'main_screen', 'is_main', 'place'
    ];
    // protected $hidden = [];
    // protected $dates = [];
    protected $translatable = [
        'title', 'type'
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

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class, 'quiz_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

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
    public function setImageAttribute($value)
    {
        $attribute_name = "image";
        $disk = "public";
        $destination_path = "/uploads/prizes";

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
