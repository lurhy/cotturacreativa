<?php namespace Quivi\Spaghettiboost\Models;

use Model;

/**
 * Model
 */
class Postcategory extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;
    use \October\Rain\Database\Traits\Sluggable;

    protected $slugs = ['slug' => 'name'];
    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'quivi_spaghettiboost_postcategories';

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
        'posts' => [
            'Quivi\Spaghettiboost\Models\Post', 
            'key' => 'category_id'
        ],
    ];

    public function beforeCreate(){
        if (empty($this->slug)) {
            unset($this->slug);
            $this->setSluggedValue('slug');
        }
    }

}
