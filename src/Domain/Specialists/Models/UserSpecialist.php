<?php

namespace Domain\Specialists\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Model;
use Domain\Bonuses\Models\CategoryEvent;
use Domain\Specialists\Models\UserSpecialistQuestion;
use Domain\Bonuses\Models\CategoryEventBonus;

class UserSpecialist extends Model
{
    use CrudTrait;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'user_specialists';
    // protected $primaryKey = 'id';
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = [
        'wrong_count',
        'right_count',
        'user_id',
        'has_started',
        'has_ended',
        'passed',
        'category_event_id'
    ];
    // protected $hidden = [];
    // protected $dates = [];

    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */
    public function category_event(){
        return $this->belongsTo(CategoryEvent::class, 'category_event_id');
    }

    public function user_specialist_questions(){
        return $this->hasMany(UserSpecialistQuestion::class);
    }



    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */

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
}
