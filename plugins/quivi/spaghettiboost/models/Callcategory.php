<?php namespace Quivi\Spaghettiboost\Models;

use Model;

/**
 * Model
 */
class Callcategory extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'quivi_spaghettiboost_callscategories';

    /**
     * @var array rules for validation.
     */
    public $rules = [
        'name' => 'required'
    ];
    
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];
    public $translatable = [
        'name',
    ];

    public $hasMany = [
        'calls' => [
            'Quivi\Spaghettiboost\Models\Post', 
            'key' => 'category_id'
        ],
    ];

}
