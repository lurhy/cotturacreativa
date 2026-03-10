<?php namespace Quivi\Spaghettiboost\Models;

use Model;
use Illuminate\Support\Carbon;

/**
 * Model
 */
class Call extends Model
{
    use \October\Rain\Database\Traits\Validation;
    use \October\Rain\Database\Traits\SoftDelete;
    use \October\Rain\Database\Traits\Sluggable;

    use \October\Rain\Database\Traits\Multisite;

    /**
     * @var string table in the database used by the model.
     */
    public $table = 'quivi_spaghettiboost_calls';

    /**
     * @var array rules for validation.
     */
    public $rules = [
        'title' => 'required'
    ];

    /**
     * @var array dates to cast from the database.
     */
    protected $dates = [
        'date_from',
        'date_to',
        'published_at',
        'created_at',
        'deleted_at'
    ]; 

    protected $propagatable = [];
    public $implement = ['@RainLab.Translate.Behaviors.TranslatableModel'];

    protected $slugs = ['slug' => 'title'];

    protected $jsonable = [
        'extra',
        'content',
        'links',
    ];

    public $with = [
        'cover_thumbnail'
    ];

    public $attachOne = [
        'cover'     =>  'System\Models\File',
        'cover_thumbnail' =>  'System\Models\File',
        'seo_cover'     =>  'System\Models\File',
    ];

    public $attachMany = [
        'images'     =>  'System\Models\File',
    ];

    public $morphOne = [
        'boxes_contents' => [    // Any name you want
            \OFFLINE\Boxes\Models\Content::class,
            'name' => 'content' // Has to be called 'content'
        ]
    ];

    public $belongsToMany = [
        'categories' => [
            'Quivi\Spaghettiboost\Models\Callcategory',
            'table' => 'quivi_spaghettiboost_calls_callscategories',
            'key' => 'call_id',
            'otherKey' => 'callcategory_id',
            'order' => 'name asc'
        ],
    ];

    public function scopePublished($q) {
        return $q->where('published','=', 1);
    }
    
    public function scopeHighlighted($q) {
        return $q->where('highlight','=', 1);
    }
    public function scopeExpired($q) {
        return $q->where('date_to','<', Carbon::now());
    }
    public function scopeAvailable($q) {
        return $q->where('date_to', '>', Carbon::now());
    }

    public function beforeSave(){
        unset($this->slug);
        $this->setSluggedValue('slug', 'title'); // sovrascrive sempre lo slug con il valore del titolo
        
        if (empty($this->spaghetti_meta_title)) $this->spaghetti_meta_title = $this->title;

    }

}
