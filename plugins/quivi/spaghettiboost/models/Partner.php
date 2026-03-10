<?php namespace Quivi\Spaghettiboost\Models;

use Model;

/**
 * Model
 */
class Partner extends Model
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
    public $table = 'quivi_spaghettiboost_partners';

    /**
     * @var array rules for validation.
     */
    public $rules = [
    ];

    public $belongsToMany = [
        'posts' => [
            'Quivi\Spaghettiboost\Models\Post',
            'table' => 'quivi_spaghettiboost_posts_partners',
            'key' => 'partner_id',
            'otherKey' => 'post_id',
        ],
    ];

    protected $jsonable = ['social'];

}
