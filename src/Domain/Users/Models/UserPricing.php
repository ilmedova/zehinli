<?php

namespace Domain\Users\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Domain\Pricings\Models\Pricing;
use Illuminate\Database\Eloquent\Model;

class UserPricing extends Model
{
    use CrudTrait;

    /*
    |--------------------------------------------------------------------------
    | GLOBAL VARIABLES
    |--------------------------------------------------------------------------
    */

    protected $table = 'user_pricings';
    // protected $primaryKey = 'id';
    // public $timestamps = false;
    protected $guarded = ['id'];
    protected $fillable = [
        'user_id',
        'pricing_id',
        'start_date',
        'end_date',
        'external_user_id',
        'external_user_mode',
        'is_gift',
        'paid_at',
        'billing_id'
    ];
    // protected $hidden = [];
    // protected $dates = [];

    /*
    |--------------------------------------------------------------------------
    | FUNCTIONS
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | RELATIONS
    |--------------------------------------------------------------------------
    */
    public function user(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function price(){
        return $this->belongsTo(Pricing::class, 'pricing_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'external_user_id');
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
}
