<?php namespace Quivi\Spaghettiboost\Models;

use Model;
use October\Rain\Database\Traits\Sluggable;

/**
 * Model
 */
class Author extends Model
{

    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];
    public $translatable = [
        'description',
        'social'
    ];

    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;
    use Sluggable;

    protected $slugs = ['slug' => 'firstname,lastname'];

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at'];

    protected $jsonable = ['social'];

    public $hasMany = [
        'posts'  =>  'Quivi\Spaghettiboost\Models\Post',
    ];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'quivi_spaghettiboost_authors';

    /**
     * @var array rules for validation.
     */
    public $rules = [
        'firstname' => 'required',
        'lastname' => 'required',
    ];

    public function beforeCreate()
    {
        $this->slug = $this->generateSlug();
    }

    protected function generateSlug()
    {
        return str_slug($this->firstname . ' ' . $this->lastname);
    }

    public function getFullnameAttribute(){
        return $this->firstname.' '.$this->lastname;
    }

    
}
