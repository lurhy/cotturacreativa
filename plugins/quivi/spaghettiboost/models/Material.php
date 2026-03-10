<?php namespace Quivi\Spaghettiboost\Models;

use Model;

/**
 * Model
 */
class Material extends Model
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
    public $table = 'quivi_spaghettiboost_materials';


    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];
    public $translatable = [
        'name',
    ];

    /**
     * @var array rules for validation.
     */
    public $rules = [
        'name'  =>  'required',
    ];

    public $hasMany = [
        'products' => [
            'Offline\Mall\Models\Product', 
            'key' => 'spaghetti_material_id'
        ]
    ];

}
