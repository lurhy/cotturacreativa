<?php namespace Quivi\Spaghettiboost\Models;

use Model;

/**
 * Message Model
 *
 * @link https://docs.octobercms.com/3.x/extend/system/models.html
 */
class Registration extends Model
{
    use \October\Rain\Database\Traits\Validation;

    /**
     * @var string table name
     */
    public $table = 'quivi_spaghettiboost_registrations';

    /**
     * @var array rules for validation
     */
    public $rules = [];

    public $jsonable = [
        'attitudes'
    ];

    public $attachOne = [
        'cv'                    =>  'System\Models\File',
        'portfolio'               =>  'System\Models\File',
    ];

}
