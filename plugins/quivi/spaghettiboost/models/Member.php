<?php namespace Quivi\Spaghettiboost\Models;

use Model;
use System\Models\File;
use OFFLINE\Boxes\Models\Page;

/**
 * Model
 */
class Member extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;
    use \October\Rain\Database\Traits\Sluggable;

    use \October\Rain\Database\Traits\Multisite;

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = ['deleted_at'];
    protected $slugs = ['slug' => ['firstname', 'lastname']];

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'quivi_spaghettiboost_members';

    /**
     * @var array rules for validation.
     */
    public $rules = [
        'firstname' => 'required'
    ];

    protected $jsonable = [
        'extra',
        'bio',
        'social'
    ];
    
    protected $propagatable = [];
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    protected $fillable = array( // FAKER
        'published',
        'firstname',
        'lastname',
        'slug',
    );

    public $attachOne = [
        'cover' =>  'System\Models\File',
        'seo_cover' =>  'System\Models\File',
    ];

    public $morphOne = [
        'boxes_bio' => [    // Any name you want
            \OFFLINE\Boxes\Models\Content::class,
            'name' => 'content' // Has to be called 'content'
        ]
    ];

    public function beforeSave() 
    {
        // Force creation of slug
        if (empty($this->slug)) {
            unset($this->slug);
            $this->setSluggedValue('slug', $this->firstname.'-'.$this->lastname);
        }

        if (empty($this->spaghetti_meta_title)) $this->spaghetti_meta_title = $this->firstname.' '.$this->lastname;
    }

    public function scopeHighlighted($q) {
        return $q->where('highlight','=', 1);
    }
    

}
