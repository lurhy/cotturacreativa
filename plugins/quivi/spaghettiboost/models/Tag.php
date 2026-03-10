<?php namespace Quivi\Spaghettiboost\Models;

use Model;

/**
 * Model
 */
class Tag extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;
    use \October\Rain\Database\Traits\Sluggable;

    protected $slugs = ['slug' => 'name'];
    
    public $implement = ['RainLab.Translate.Behaviors.TranslatableModel'];
    public $translatable = ['name'];
    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at'];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'quivi_spaghettiboost_tags';

    /**
     * @var array rules for validation.
     */
    public $rules = [
        'name'  =>  'required',
    ];

    public $belongsToMany = [
        'posts' => [
            'Quivi\Spaghettiboost\Models\Post',
            'table' => 'quivi_spaghettiboost_posts_tags',
            'key' => 'tag_id',
            'otherKey' => 'post_id',
            'order' => 'title asc'
        ],
    ];

    public function beforeCreate(){
        if (empty($this->slug)) {
            unset($this->slug);
            $this->setSluggedValue('slug');
        }
    }

}
